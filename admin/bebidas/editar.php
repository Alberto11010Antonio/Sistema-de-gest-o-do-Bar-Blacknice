<?php
session_start();


require_once '../../includes/session.php';
verificarSessao('admin');

require_once __DIR__ . '/../../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Verificar se tem ID da bebida
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$bebida_id = $_GET['id'];

// Buscar bebida
$query = "SELECT b.*, c.nome as categoria_nome 
          FROM bebidas b
          LEFT JOIN categorias_bebidas c ON b.categoria_id = c.id
          WHERE b.id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $bebida_id);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    header('Location: index.php');
    exit();
}

$bebida = $stmt->fetch(PDO::FETCH_ASSOC);

// Buscar categorias
$query = "SELECT * FROM categorias_bebidas ORDER BY nome";
$stmt = $db->prepare($query);
$stmt->execute();
$categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Atualizar bebida
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $marca = $_POST['marca'];
    $categoria_id = $_POST['categoria_id'];
    $preco = $_POST['preco'];
    $stock = $_POST['stock'];
    $unidade_medida = $_POST['unidade_medida'];
    $descricao = $_POST['descricao'];
    $stock_minimo = $_POST['stock_minimo'];
    
    try {
        $query = "UPDATE bebidas SET 
                    nome = :nome,
                    marca = :marca,
                    categoria_id = :categoria_id,
                    preco = :preco,
                    stock = :stock,
                    unidade_medida = :unidade_medida,
                    descricao = :descricao,
                    stock_minimo = :stock_minimo
                  WHERE id = :id";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':marca', $marca);
        $stmt->bindParam(':categoria_id', $categoria_id);
        $stmt->bindParam(':preco', $preco);
        $stmt->bindParam(':stock', $stock);
        $stmt->bindParam(':unidade_medida', $unidade_medida);
        $stmt->bindParam(':descricao', $descricao);
        $stmt->bindParam(':stock_minimo', $stock_minimo);
        $stmt->bindParam(':id', $bebida_id);
        $stmt->execute();
        
        // Registrar atividade
        registrarAtividade("Editou bebida: $nome (ID: $bebida_id)", 'Bebidas');
        
        $sucesso = "Bebida atualizada com sucesso!";
        
        // Atualizar dados da bebida
        $query = "SELECT b.*, c.nome as categoria_nome 
                  FROM bebidas b
                  LEFT JOIN categorias_bebidas c ON b.categoria_id = c.id
                  WHERE b.id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $bebida_id);
        $stmt->execute();
        $bebida = $stmt->fetch(PDO::FETCH_ASSOC);
        
    } catch(PDOException $e) {
        $erro = "Erro ao atualizar bebida: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Bebida - Bar Blacknice</title>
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
        .preview-card {
            border: 2px dashed #dee2e6;
            padding: 20px;
            border-radius: 10px;
            background: #f8f9fa;
        }
        .stock-alerta {
            color: #dc3545;
            font-weight: bold;
        }
        .stock-bom {
            color: #28a745;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?php include '../../includes/sidebar_admin.php'; ?>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <!-- Header -->
                <div class="content-header d-flex justify-content-between align-items-center py-3">
                    <h2>Editar Bebida</h2>
                    <div>
                        <span class="me-3"><?php echo $_SESSION['usuario_nome']; ?></span>
                        <a href="../../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                    </div>
                </div>

                <!-- Formulário de Edição -->
                <div class="row mt-4">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h5>Editar Bebida: <?php echo htmlspecialchars($bebida['nome']); ?></h5>
                            </div>
                            <div class="card-body">
                                <?php if (isset($sucesso)): ?>
                                    <div class="alert alert-success"><?php echo $sucesso; ?></div>
                                <?php endif; ?>
                                
                                <?php if (isset($erro)): ?>
                                    <div class="alert alert-danger"><?php echo $erro; ?></div>
                                <?php endif; ?>
                                
                                <form method="POST" action="">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="nome" class="form-label">Nome da Bebida *</label>
                                            <input type="text" class="form-control" id="nome" name="nome" 
                                                   value="<?php echo htmlspecialchars($bebida['nome']); ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="marca" class="form-label">Marca *</label>
                                            <input type="text" class="form-control" id="marca" name="marca" 
                                                   value="<?php echo htmlspecialchars($bebida['marca']); ?>" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="categoria_id" class="form-label">Categoria *</label>
                                            <select class="form-control" id="categoria_id" name="categoria_id" required>
                                                <option value="">Selecione uma categoria...</option>
                                                <?php foreach ($categorias as $categoria): ?>
                                                    <option value="<?php echo $categoria['id']; ?>" 
                                                        <?php echo ($bebida['categoria_id'] == $categoria['id']) ? 'selected' : ''; ?>>
                                                        <?php echo htmlspecialchars($categoria['nome']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="preco" class="form-label">Preço (kz) *</label>
                                            <input type="number" step="0.01" class="form-control" id="preco" name="preco" 
                                                   value="<?php echo $bebida['preco']; ?>" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="stock" class="form-label">Stock Atual *</label>
                                            <input type="number" class="form-control" id="stock" name="stock" 
                                                   value="<?php echo $bebida['stock']; ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="stock_minimo" class="form-label">Stock Mínimo *</label>
                                            <input type="number" class="form-control" id="stock_minimo" name="stock_minimo" 
                                                   value="<?php echo $bebida['stock_minimo'] ?? 10; ?>" required>
                                            <div class="form-text">
                                                <span id="statusStock" class="
                                                    <?php echo ($bebida['stock'] <= ($bebida['stock_minimo'] ?? 10)) ? 'stock-alerta' : 'stock-bom'; ?>">
                                                    <?php 
                                                    if ($bebida['stock'] <= ($bebida['stock_minimo'] ?? 10)) {
                                                        echo '⚠️ Stock abaixo do mínimo!';
                                                    } else {
                                                        echo '✓ Stock suficiente';
                                                    }
                                                    ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="unidade_medida" class="form-label">Unidade de Medida *</label>
                                            <select class="form-control" id="unidade_medida" name="unidade_medida" required>
                                                <option value="Litro" <?php echo ($bebida['unidade_medida'] == 'Litro') ? 'selected' : ''; ?>>Litro (L)</option>
                                                <option value="Mililitro" <?php echo ($bebida['unidade_medida'] == 'Mililitro') ? 'selected' : ''; ?>>Mililitro (ml)</option>
                                                <option value="Garrafa" <?php echo ($bebida['unidade_medida'] == 'Garrafa') ? 'selected' : ''; ?>>Garrafa</option>
                                                <option value="Lata" <?php echo ($bebida['unidade_medida'] == 'Lata') ? 'selected' : ''; ?>>Lata</option>
                                                <option value="Copo" <?php echo ($bebida['unidade_medida'] == 'Copo') ? 'selected' : ''; ?>>Copo</option>
                                                <option value="Dose" <?php echo ($bebida['unidade_medida'] == 'Dose') ? 'selected' : ''; ?>>Dose</option>
                                                <option value="Garrafão" <?php echo ($bebida['unidade_medida'] == 'Garrafão') ? 'selected' : ''; ?>>Garrafão</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="valor_stock" class="form-label">Valor Total do Stock</label>
                                            <div class="form-control" style="background: #f8f9fa;">
                                                <strong id="valorStock">
                                                    <?php echo number_format($bebida['stock'] * $bebida['preco'], 2, ',', '.'); ?>kz
                                                </strong>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="descricao" class="form-label">Descrição</label>
                                        <textarea class="form-control" id="descricao" name="descricao" rows="4"><?php echo htmlspecialchars($bebida['descricao']); ?></textarea>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between">
                                        <a href="index.php" class="btn btn-secondary">Cancelar</a>
                                        <button type="submit" class="btn btn-primary">Atualizar Bebida</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Pré-visualização -->
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h5>Pré-visualização</h5>
                            </div>
                            <div class="card-body">
                                <div class="preview-card">
                                    <h5 id="previewNome"><?php echo htmlspecialchars($bebida['nome']); ?></h5>
                                    <p class="text-muted" id="previewMarca"><?php echo htmlspecialchars($bebida['marca']); ?></p>
                                    
                                    <div class="mb-3">
                                        <span class="badge bg-primary" id="previewCategoria">
                                            <?php echo htmlspecialchars($bebida['categoria_nome']); ?>
                                        </span>
                                        <span class="badge bg-secondary" id="previewUnidade">
                                            <?php echo $bebida['unidade_medida']; ?>
                                        </span>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <h4 class="text-success" id="previewPreco">
                                            <?php echo number_format($bebida['preco'], 2, ',', '.'); ?>kz
                                        </h4>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <p><strong>Stock:</strong> 
                                            <span id="previewStock" class="
                                                <?php echo ($bebida['stock'] <= ($bebida['stock_minimo'] ?? 10)) ? 'stock-alerta' : 'stock-bom'; ?>">
                                                <?php echo $bebida['stock']; ?>
                                            </span>
                                        </p>
                                        <p><strong>Stock Mínimo:</strong> 
                                            <span id="previewStockMinimo"><?php echo $bebida['stock_minimo'] ?? 10; ?></span>
                                        </p>
                                    </div>
                                    
                                    <div class="mt-4">
                                        <h6>Estatísticas:</h6>
                                        <div class="progress mb-2">
                                            <div class="progress-bar 
                                                <?php 
                                                $percentual = ($bebida['stock'] / (($bebida['stock_minimo'] ?? 10) * 3)) * 100;
                                                if ($percentual <= 33) echo 'bg-danger';
                                                elseif ($percentual <= 66) echo 'bg-warning';
                                                else echo 'bg-success';
                                                ?>" 
                                                role="progressbar" 
                                                style="width: <?php echo min($percentual, 100); ?>%">
                                            </div>
                                        </div>
                                        <small class="text-muted">
                                            Nível de stock: 
                                            <?php 
                                            if ($percentual <= 33) echo 'Baixo';
                                            elseif ($percentual <= 66) echo 'Médio';
                                            else echo 'Alto';
                                            ?>
                                        </small>
                                    </div>
                                </div>
                                
                                <!-- Histórico de Atualizações -->
                                <div class="card mt-4">
                                    <div class="card-header">
                                        <h6>Informações Adicionais</h6>
                                    </div>
                                    <div class="card-body">
                                        <p><strong>ID:</strong> <?php echo $bebida['id']; ?></p>
                                        <p><strong>Registrado em:</strong> <?php echo date('d/m/Y H:i', strtotime($bebida['data_registro'])); ?></p>
                                        <p><strong>Última atualização:</strong> <?php echo date('d/m/Y H:i'); ?></p>
                                        
                                        <div class="mt-3">
                                            <a href="remover.php?id=<?php echo $bebida_id; ?>" 
                                               class="btn btn-sm btn-danger w-100"
                                               onclick="return confirm('Tem certeza que deseja remover esta bebida? Esta ação não pode ser desfeita.')">
                                                Remover Bebida
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer mt-auto py-3 bg-light " style="margin-left: 25%; width: 75%;">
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
        
        // Atualizar pré-visualização em tempo real
        document.addEventListener('DOMContentLoaded', function() {
            const nomeInput = document.getElementById('nome');
            const marcaInput = document.getElementById('marca');
            const categoriaSelect = document.getElementById('categoria_id');
            const precoInput = document.getElementById('preco');
            const stockInput = document.getElementById('stock');
            const stockMinimoInput = document.getElementById('stock_minimo');
            const unidadeSelect = document.getElementById('unidade_medida');
            
            function atualizarPreview() {
                // Atualizar nome
                document.getElementById('previewNome').textContent = nomeInput.value || 'Nome da Bebida';
                
                // Atualizar marca
                document.getElementById('previewMarca').textContent = marcaInput.value || 'Marca';
                
                // Atualizar categoria
                const categoriaSelecionada = categoriaSelect.options[categoriaSelect.selectedIndex];
                document.getElementById('previewCategoria').textContent = categoriaSelecionada.text || 'Categoria';
                
                // Atualizar preço
                const preco = parseFloat(precoInput.value) || 0;
                document.getElementById('previewPreco').textContent = 
                    preco.toFixed(2).replace('.', ',') + 'kz';
                
                // Atualizar stock
                const stock = parseInt(stockInput.value) || 0;
                document.getElementById('previewStock').textContent = stock;
                
                // Atualizar stock mínimo
                const stockMinimo = parseInt(stockMinimoInput.value) || 10;
                document.getElementById('previewStockMinimo').textContent = stockMinimo;
                
                // Atualizar status do stock
                const statusStock = document.getElementById('statusStock');
                const previewStock = document.getElementById('previewStock');
                
                if (stock <= stockMinimo) {
                    statusStock.textContent = '⚠️ Stock abaixo do mínimo!';
                    statusStock.className = 'stock-alerta';
                    previewStock.className = 'stock-alerta';
                } else {
                    statusStock.textContent = '✓ Stock suficiente';
                    statusStock.className = 'stock-bom';
                    previewStock.className = 'stock-bom';
                }
                
                // Atualizar valor do stock
                const valorStock = document.getElementById('valorStock');
                valorStock.textContent = (stock * preco).toFixed(2).replace('.', ',') + 'kz';
                
                // Atualizar unidade
                const unidadeSelecionada = unidadeSelect.options[unidadeSelect.selectedIndex];
                document.getElementById('previewUnidade').textContent = unidadeSelecionada.text || 'Unidade';
                
                // Atualizar barra de progresso
                const percentual = (stock / (stockMinimo * 3)) * 100;
                const progressBar = document.querySelector('.progress-bar');
                progressBar.style.width = Math.min(percentual, 100) + '%';
                
                if (percentual <= 33) {
                    progressBar.className = 'progress-bar bg-danger';
                } else if (percentual <= 66) {
                    progressBar.className = 'progress-bar bg-warning';
                } else {
                    progressBar.className = 'progress-bar bg-success';
                }
            }
            
            // Adicionar event listeners
            nomeInput.addEventListener('input', atualizarPreview);
            marcaInput.addEventListener('input', atualizarPreview);
            categoriaSelect.addEventListener('change', atualizarPreview);
            precoInput.addEventListener('input', atualizarPreview);
            stockInput.addEventListener('input', atualizarPreview);
            stockMinimoInput.addEventListener('input', atualizarPreview);
            unidadeSelect.addEventListener('change', atualizarPreview);
            
            // Atualizar inicialmente
            atualizarPreview();
        });
    </script>
</body>
</html>