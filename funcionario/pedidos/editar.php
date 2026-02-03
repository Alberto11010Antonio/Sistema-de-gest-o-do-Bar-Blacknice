<?php
session_start();
require_once '../../includes/session.php';
verificarSessao('funcionario');

require_once '../../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Verificar se tem ID do pedido
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$pedido_id = $_GET['id'];

// Buscar informações do pedido
$query = "SELECT p.*, m.numero as mesa_numero, m.status as mesa_status, 
                 c.nome as cliente_nome, c.telefone as cliente_telefone
          FROM pedidos p
          LEFT JOIN mesas m ON p.mesa_id = m.id
          LEFT JOIN clientes c ON p.cliente_id = c.id
          WHERE p.id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $pedido_id);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    header('Location: index.php');
    exit();
}

$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

// Verificar se o pedido pode ser editado
if ($pedido['status'] != 'aberto') {
    header('Location: index.php');
    exit();
}

// Buscar itens do pedido
$query = "SELECT pi.*, b.nome as bebida_nome, b.marca as bebida_marca, 
                 b.categoria_id, b.preco as preco_unitario, b.unidade_medida
          FROM pedido_itens pi
          JOIN bebidas b ON pi.bebida_id = b.id
          WHERE pi.pedido_id = :pedido_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':pedido_id', $pedido_id);
$stmt->execute();
$itens = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Buscar bebidas disponíveis
$query = "SELECT b.*, c.nome as categoria_nome 
          FROM bebidas b
          JOIN categorias_bebidas c ON b.categoria_id = c.id
          WHERE b.stock > 0
          ORDER BY c.nome, b.nome";
$stmt = $db->prepare($query);
$stmt->execute();
$bebidas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Agrupar bebidas por categoria
$bebidas_por_categoria = [];
foreach ($bebidas as $bebida) {
    $categoria = $bebida['categoria_nome'];
    if (!isset($bebidas_por_categoria[$categoria])) {
        $bebidas_por_categoria[$categoria] = [];
    }
    $bebidas_por_categoria[$categoria][] = $bebida;
}

// Adicionar item ao pedido
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['adicionar_item'])) {
    $bebida_id = $_POST['bebida_id'];
    $quantidade = $_POST['quantidade'];
    
    // Verificar se a bebida já está no pedido
    $query = "SELECT * FROM pedido_itens 
              WHERE pedido_id = :pedido_id AND bebida_id = :bebida_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':pedido_id', $pedido_id);
    $stmt->bindParam(':bebida_id', $bebida_id);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        // Atualizar quantidade
        $query = "UPDATE pedido_itens 
                  SET quantidade = quantidade + :quantidade 
                  WHERE pedido_id = :pedido_id AND bebida_id = :bebida_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':pedido_id', $pedido_id);
        $stmt->bindParam(':bebida_id', $bebida_id);
        $stmt->bindParam(':quantidade', $quantidade);
        $stmt->execute();
    } else {
        // Buscar preço da bebida
        $query = "SELECT preco FROM bebidas WHERE id = :bebida_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':bebida_id', $bebida_id);
        $stmt->execute();
        $bebida_preco = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Inserir novo item
        $query = "INSERT INTO pedido_itens (pedido_id, bebida_id, quantidade, preco_unitario) 
                  VALUES (:pedido_id, :bebida_id, :quantidade, :preco)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':pedido_id', $pedido_id);
        $stmt->bindParam(':bebida_id', $bebida_id);
        $stmt->bindParam(':quantidade', $quantidade);
        $stmt->bindParam(':preco', $bebida_preco['preco']);
        $stmt->execute();
    }
    
    // Atualizar stock
    $query = "UPDATE bebidas SET stock = stock - :quantidade WHERE id = :bebida_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':bebida_id', $bebida_id);
    $stmt->bindParam(':quantidade', $quantidade);
    $stmt->execute();
    
    // Atualizar total do pedido
    atualizarTotalPedido($pedido_id, $db);
    
    registrarAtividade("Adicionou item ao pedido #$pedido_id", 'Pedidos');
    
    header("Location: editar.php?id=$pedido_id");
    exit();
}

// Remover item do pedido
if (isset($_GET['remover_item'])) {
    $item_id = $_GET['remover_item'];
    
    // Buscar informações do item
    $query = "SELECT * FROM pedido_itens WHERE id = :item_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':item_id', $item_id);
    $stmt->execute();
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($item && $item['pedido_id'] == $pedido_id) {
        // Devolver ao stock
        $query = "UPDATE bebidas SET stock = stock + :quantidade WHERE id = :bebida_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':bebida_id', $item['bebida_id']);
        $stmt->bindParam(':quantidade', $item['quantidade']);
        $stmt->execute();
        
        // Remover item
        $query = "DELETE FROM pedido_itens WHERE id = :item_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':item_id', $item_id);
        $stmt->execute();
        
        // Atualizar total
        atualizarTotalPedido($pedido_id, $db);
        
        registrarAtividade("Removeu item do pedido #$pedido_id", 'Pedidos');
    }
    
    header("Location: editar.php?id=$pedido_id");
    exit();
}

// Atualizar quantidade de item
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['atualizar_quantidade'])) {
    $item_id = $_POST['item_id'];
    $nova_quantidade = $_POST['quantidade'];
    
    // Buscar item atual
    $query = "SELECT * FROM pedido_itens WHERE id = :item_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':item_id', $item_id);
    $stmt->execute();
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($item && $item['pedido_id'] == $pedido_id) {
        $diferenca = $nova_quantidade - $item['quantidade'];
        
        if ($diferenca != 0) {
            // Atualizar stock
            $query = "UPDATE bebidas SET stock = stock - :diferenca WHERE id = :bebida_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':diferenca', $diferenca);
            $stmt->bindParam(':bebida_id', $item['bebida_id']);
            $stmt->execute();
            
            // Atualizar quantidade no pedido
            $query = "UPDATE pedido_itens SET quantidade = :quantidade WHERE id = :item_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':quantidade', $nova_quantidade);
            $stmt->bindParam(':item_id', $item_id);
            $stmt->execute();
            
            // Atualizar total
            atualizarTotalPedido($pedido_id, $db);
            
            registrarAtividade("Atualizou quantidade no pedido #$pedido_id", 'Pedidos');
        }
    }
    
    header("Location: editar.php?id=$pedido_id");
    exit();
}

// Fechar pedido
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['fechar_pedido'])) {
    $query = "UPDATE pedidos SET status = 'fechado' WHERE id = :pedido_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':pedido_id', $pedido_id);
    $stmt->execute();
    
    // Liberar mesa se estiver ocupada
    if ($pedido['mesa_status'] == 'ocupada') {
        $query = "UPDATE mesas SET status = 'livre' WHERE id = :mesa_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':mesa_id', $pedido['mesa_id']);
        $stmt->execute();
    }
    
    registrarAtividade("Fechou pedido #$pedido_id", 'Pedidos');
    
    header('Location: index.php?sucesso=1');
    exit();
}

// Cancelar pedido
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cancelar_pedido'])) {
    // Devolver todos os itens ao stock
    $query = "SELECT pi.* FROM pedido_itens pi WHERE pi.pedido_id = :pedido_id";
    $stmt = $db->prepare($query);
$stmt->bindParam(':pedido_id', $pedido_id);
$stmt->execute();
$itens_cancelar = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($itens_cancelar as $item) {
    $query = "UPDATE bebidas SET stock = stock + :quantidade WHERE id = :bebida_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':quantidade', $item['quantidade']);
    $stmt->bindParam(':bebida_id', $item['bebida_id']);
    $stmt->execute();
}

// Cancelar pedido
$query = "UPDATE pedidos SET status = 'cancelado' WHERE id = :pedido_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':pedido_id', $pedido_id);
$stmt->execute();

// Liberar mesa
if ($pedido['mesa_status'] == 'ocupada') {
    $query = "UPDATE mesas SET status = 'livre' WHERE id = :mesa_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':mesa_id', $pedido['mesa_id']);
    $stmt->execute();
}

registrarAtividade("Cancelou pedido #$pedido_id", 'Pedidos');

header('Location: index.php?cancelado=1');
exit();
}

// Função para atualizar total do pedido
function atualizarTotalPedido($pedido_id, $db) {
$query = "SELECT SUM(quantidade * preco_unitario) as total 
          FROM pedido_itens 
          WHERE pedido_id = :pedido_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':pedido_id', $pedido_id);
$stmt->execute();
$resultado = $stmt->fetch(PDO::FETCH_ASSOC);

$total = $resultado['total'] ?? 0;

$query = "UPDATE pedidos SET total = :total WHERE id = :pedido_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':total', $total);
$stmt->bindParam(':pedido_id', $pedido_id);
$stmt->execute();
}

// Atualizar total ao carregar
atualizarTotalPedido($pedido_id, $db);

// Rebuscar pedido com total atualizado
$query = "SELECT total FROM pedidos WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $pedido_id);
$stmt->execute();
$pedido_total = $stmt->fetch(PDO::FETCH_ASSOC);
$pedido['total'] = $pedido_total['total'];
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pedido - Bar Blacknice</title>
    <link rel="stylesheet" href="../../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .sidebar {
            background: #1e3a8a;
            min-height: 100vh;
            color: white;
        }
        .content-header {
            background: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }
        .pedido-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
        }
        .item-pedido {
            border-bottom: 1px solid #dee2e6;
            padding: 15px 0;
        }
        .item-pedido:last-child {
            border-bottom: none;
        }
        .categoria-bebidas {
            max-height: 400px;
            overflow-y: auto;
        }
        .bebida-item {
            padding: 10px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            margin-bottom: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .bebida-item:hover {
            background: #f8f9fa;
        }
        .quantidade-control {
            display: flex;
            align-items: center;
            gap: 10px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?php include '../../includes/sidebar_funcionario.php'; ?>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <!-- Header -->
                <div class="content-header d-flex justify-content-between align-items-center py-3">
                    <h2>Editar Pedido #<?php echo $pedido_id; ?></h2>
                    <div>
                        <span class="me-3"><?php echo $_SESSION['usuario_nome']; ?></span>
                        <a href="../../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                    </div>
                </div>

                <!-- Informações do Pedido -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body pedido-info">
                                <div class="row">
                                    <div class="col-md-3">
                                        <p><strong>Mesa:</strong> <?php echo $pedido['mesa_numero']; ?></p>
                                        <p><strong>Status Mesa:</strong> 
                                            <span class="badge bg-<?php echo $pedido['mesa_status'] == 'ocupada' ? 'danger' : 'success'; ?>">
                                                <?php echo ucfirst($pedido['mesa_status']); ?>
                                            </span>
                                        </p>
                                    </div>
                                    <div class="col-md-3">
                                        <p><strong>Cliente:</strong> <?php echo htmlspecialchars($pedido['cliente_nome']); ?></p>
                                        <p><strong>Telefone:</strong> <?php echo $pedido['cliente_telefone']; ?></p>
                                    </div>
                                    <div class="col-md-3">
                                        <p><strong>Data:</strong> <?php echo date('d/m/Y', strtotime($pedido['data_pedido'])); ?></p>
                                        <p><strong>Hora:</strong> <?php echo date('H:i', strtotime($pedido['data_pedido'])); ?></p>
                                    </div>
                                    <div class="col-md-3 text-end">
                                        <div class="h3 text-success">Total: <?php echo number_format($pedido['total'], 2, ',', '.'); ?>kz</div>
                                        <span class="badge bg-success">Pedido Aberto</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Itens do Pedido -->
                <div class="row mt-4">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5>Itens do Pedido</h5>
                                <span class="badge bg-primary"><?php echo count($itens); ?> itens</span>
                            </div>
                            <div class="card-body">
                                <?php if (count($itens) > 0): ?>
                                    <?php foreach ($itens as $item): ?>
                                        <div class="item-pedido">
                                            <div class="row align-items-center">
                                                <div class="col-md-6">
                                                    <h6 class="mb-1"><?php echo htmlspecialchars($item['bebida_nome']); ?></h6>
                                                    <small class="text-muted">
                                                        <?php echo htmlspecialchars($item['bebida_marca']); ?> • 
                                                        <?php echo number_format($item['preco_unitario'], 2, ',', '.'); ?>kz
                                                    </small>
                                                </div>
                                                <div class="col-md-4">
                                                    <form method="POST" action="" class="quantidade-control">
                                                        <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                                        <button type="button" class="btn btn-sm btn-outline-secondary" 
                                                                onclick="this.parentNode.querySelector('input').stepDown()">-</button>
                                                        <input type="number" name="quantidade" 
                                                               value="<?php echo $item['quantidade']; ?>" 
                                                               min="1" class="form-control form-control-sm text-center" 
                                                               style="width: 60px;">
                                                        <button type="button" class="btn btn-sm btn-outline-secondary" 
                                                                onclick="this.parentNode.querySelector('input').stepUp()">+</button>
                                                        <button type="submit" name="atualizar_quantidade" 
                                                                class="btn btn-sm btn-primary">Atualizar</button>
                                                    </form>
                                                </div>
                                                <div class="col-md-2 text-end">
                                                    <strong><?php echo number_format($item['quantidade'] * $item['preco_unitario'], 2, ',', '.'); ?>kz</strong>
                                                    <br>
                                                    <a href="?id=<?php echo $pedido_id; ?>&remover_item=<?php echo $item['id']; ?>" 
                                                       class="btn btn-sm btn-danger mt-1" 
                                                       onclick="return confirm('Remover este item do pedido?')">
                                                        Remover
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="alert alert-info text-center">
                                        Nenhum item adicionado ao pedido. Adicione bebidas abaixo.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Adicionar Bebidas -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5>Adicionar Bebidas</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="" id="formAdicionarItem">
                                    <div class="mb-3">
                                        <label for="bebida_id" class="form-label">Selecionar Bebida</label>
                                        <select class="form-control" id="bebida_id" name="bebida_id" required>
                                            <option value="">Selecione uma bebida...</option>
                                            <?php foreach ($bebidas_por_categoria as $categoria => $bebidas_cat): ?>
                                                <optgroup label="<?php echo htmlspecialchars($categoria); ?>">
                                                    <?php foreach ($bebidas_cat as $bebida): ?>
                                                        <option value="<?php echo $bebida['id']; ?>" 
                                                                data-preco="<?php echo $bebida['preco']; ?>"
                                                                data-stock="<?php echo $bebida['stock']; ?>">
                                                            <?php echo htmlspecialchars($bebida['nome']); ?> - 
                                                            <?php echo htmlspecialchars($bebida['marca']); ?> 
                                                            (<?php echo number_format($bebida['preco'], 2, ',', '.'); ?>kz)
                                                            - Stock: <?php echo $bebida['stock']; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </optgroup>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label for="quantidade" class="form-label">Quantidade</label>
                                                <input type="number" class="form-control" id="quantidade" name="quantidade" min="1" value="1" required>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label class="form-label">Preço Unitário</label>
                                                <div class="form-control" id="preco_unitario" style="background: #f8f9fa;">
                                                    0,00kz
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="form-control" style="background: #f8f9fa;">
                                            <strong>Total: </strong><span id="total_item">0,00kz</span>
                                        </div>
                                    </div>
                                    
                                    <button type="submit" name="adicionar_item" class="btn btn-primary w-100">Adicionar ao Pedido</button>
                                </form>
                            </div>
                        </div>

                        <!-- Ações do Pedido -->
                        <div class="card mt-4">
                            <div class="card-header">
                                <h5>Ações do Pedido</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <form method="POST" action="" onsubmit="return confirm('Tem certeza que deseja fechar este pedido?')">
                                        <button type="submit" name="fechar_pedido" class="btn btn-success w-100 mb-2">
                                            Fechar Pedido e Liberar Mesa
                                        </button>
                                    </form>
                                    
                                    <form method="POST" action="" onsubmit="return confirm('Tem certeza que deseja cancelar este pedido? Todos os itens serão devolvidos ao stock.')">
                                        <button type="submit" name="cancelar_pedido" class="btn btn-danger w-100 mb-2">
                                            Cancelar Pedido
                                        </button>
                                    </form>
                                    
                                    <a href="index.php" class="btn btn-secondary w-100">Voltar para Pedidos</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer mt-auto py-3 bg-light fixed-bottom" style="margin-left: 25%; width: 75%;">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 text-center">
                    <span class="text-muted">© <?php echo date('Y'); ?> Bar Blacknice - 
                    <span id="dataAtual"><?php echo date('d/m/Y'); ?></span></span>
                </div>
            </div>
        </div>
    </footer>

    <script src="../../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        function atualizarData() {
            const data = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('dataAtual').textContent = data.toLocaleDateString('pt-PT', options);
        }
        atualizarData();
        
        // Atualizar preços ao selecionar bebida
        document.getElementById('bebida_id').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const preco = selectedOption.dataset.preco || 0;
            const stock = selectedOption.dataset.stock || 0;
            
            document.getElementById('preco_unitario').textContent = 
                parseFloat(preco).toFixed(2).replace('.', ',') + 'kz';
            
            // Atualizar quantidade máxima baseada no stock
            const quantidadeInput = document.getElementById('quantidade');
            quantidadeInput.max = stock;
            
            if (parseInt(quantidadeInput.value) > parseInt(stock)) {
                quantidadeInput.value = stock;
            }
            
            atualizarTotalItem();
        });
        
        // Atualizar total quando quantidade mudar
        document.getElementById('quantidade').addEventListener('input', atualizarTotalItem);
        
        function atualizarTotalItem() {
            const bebidaSelect = document.getElementById('bebida_id');
            const selectedOption = bebidaSelect.options[bebidaSelect.selectedIndex];
            const preco = selectedOption ? parseFloat(selectedOption.dataset.preco || 0) : 0;
            const quantidade = parseInt(document.getElementById('quantidade').value) || 0;
            const total = preco * quantidade;
            
            document.getElementById('total_item').textContent = 
                total.toFixed(2).replace('.', ',') + 'kz';
        }
        
        // Formatar números
        function formatarNumero(numero) {
            return numero.toFixed(2).replace('.', ',');
        }
    </script>
</body>
</html>