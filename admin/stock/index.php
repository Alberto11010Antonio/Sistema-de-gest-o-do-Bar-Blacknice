<?php
session_start();
require_once '../../includes/session.php';
verificarSessao('admin');

require_once '../../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Atualizar stock
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['atualizar_stock'])) {
    $bebida_id = $_POST['bebida_id'];
    $quantidade = $_POST['quantidade'];
    $operacao = $_POST['operacao'];
    
    $query = "UPDATE bebidas SET stock = stock ";
    if ($operacao == 'adicionar') {
        $query .= "+ :quantidade";
    } else {
        $query .= "- :quantidade";
    }
    $query .= " WHERE id = :id";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':quantidade', $quantidade);
    $stmt->bindParam(':id', $bebida_id);
    
    if ($stmt->execute()) {
        registrarAtividade('Atualizou stock da bebida ID ' . $bebida_id, 'Stock');
        header('Location: index.php?sucesso=1');
        exit();
    }
}

// Buscar bebidas com stock baixo
$query = "SELECT * FROM bebidas WHERE stock <= 10 ORDER BY stock ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$bebidas_baixo = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Buscar todas as bebidas
$query = "SELECT b.*, c.nome as categoria FROM bebidas b 
          LEFT JOIN categorias_bebidas c ON b.categoria_id = c.id 
          ORDER BY b.stock ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$todas_bebidas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Stock - Bar Blacknice</title>
    <link rel="stylesheet" href="../../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .sidebar {
            background: #1e3a8a;
            min-height: 100vh;
            color: white;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            border-radius: 5px;
            margin: 5px 0;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #3b82f6;
        }
        .content-header {
            background: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }
        .alerta-stock {
            border-left: 5px solid #dc3545;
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
                    <h2>Gestão de Stock</h2>
                    <div>
                        <span class="me-3"><?php echo $_SESSION['usuario_nome']; ?></span>
                        <a href="../../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                    </div>
                </div>

                <!-- Alertas de Stock Baixo -->
                <?php if (count($bebidas_baixo) > 0): ?>
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card alerta-stock">
                            <div class="card-header">
                                <h5 class="text-danger">⚠️ Alertas de Stock Baixo</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Bebida</th>
                                                <th>Marca</th>
                                                <th>Categoria</th>
                                                <th>Stock Atual</th>
                                                <th>Ação</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($bebidas_baixo as $bebida): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($bebida['nome']); ?></td>
                                                    <td><?php echo htmlspecialchars($bebida['marca']); ?></td>
                                                    <td>
                                                        <?php 
                                                        $query_cat = "SELECT nome FROM categorias_bebidas WHERE id = :id";
                                                        $stmt_cat = $db->prepare($query_cat);
                                                        $stmt_cat->bindParam(':id', $bebida['categoria_id']);
                                                        $stmt_cat->execute();
                                                        $categoria = $stmt_cat->fetch(PDO::FETCH_ASSOC);
                                                        echo $categoria['nome'];
                                                        ?>
                                                    </td>
                                                    <td class="text-danger fw-bold"><?php echo $bebida['stock']; ?></td>
                                                    <td>
                                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalRepor<?php echo $bebida['id']; ?>">
                                                            Repor Stock
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Todas as Bebidas -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Stock de Bebidas</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Bebida</th>
                                                <th>Marca</th>
                                                <th>Categoria</th>
                                                <th>Stock</th>
                                                <th>Status</th>
                                                <th>Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($todas_bebidas as $bebida): 
                                                $status = '';
                                                $badge = '';
                                                if ($bebida['stock'] <= 10) {
                                                    $status = 'Baixo';
                                                    $badge = 'danger';
                                                } elseif ($bebida['stock'] <= 20) {
                                                    $status = 'Médio';
                                                    $badge = 'warning';
                                                } else {
                                                    $status = 'Bom';
                                                    $badge = 'success';
                                                }
                                            ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($bebida['nome']); ?></td>
                                                    <td><?php echo htmlspecialchars($bebida['marca']); ?></td>
                                                    <td><?php echo htmlspecialchars($bebida['categoria']); ?></td>
                                                    <td><?php echo $bebida['stock']; ?></td>
                                                    <td><span class="badge bg-<?php echo $badge; ?>"><?php echo $status; ?></span></td>
                                                    <td>
                                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalRepor<?php echo $bebida['id']; ?>">
                                                            Atualizar
                                                        </button>
                                                    </td>
                                                </tr>
                                                
                                                <!-- Modal de Reposição -->
                                                <div class="modal fade" id="modalRepor<?php echo $bebida['id']; ?>" tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Atualizar Stock</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <form method="POST" action="">
                                                                <div class="modal-body">
                                                                    <p><strong>Bebida:</strong> <?php echo htmlspecialchars($bebida['nome']); ?></p>
                                                                    <p><strong>Stock Atual:</strong> <?php echo $bebida['stock']; ?></p>
                                                                    
                                                                    <input type="hidden" name="bebida_id" value="<?php echo $bebida['id']; ?>">
                                                                    
                                                                    <div class="mb-3">
                                                                        <label for="operacao<?php echo $bebida['id']; ?>" class="form-label">Operação</label>
                                                                        <select class="form-control" id="operacao<?php echo $bebida['id']; ?>" name="operacao" required>
                                                                            <option value="adicionar">Adicionar ao Stock</option>
                                                                            <option value="remover">Remover do Stock</option>
                                                                        </select>
                                                                    </div>
                                                                    
                                                                    <div class="mb-3">
                                                                        <label for="quantidade<?php echo $bebida['id']; ?>" class="form-label">Quantidade</label>
                                                                        <input type="number" class="form-control" id="quantidade<?php echo $bebida['id']; ?>" name="quantidade" min="1" required>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                                    <button type="submit" name="atualizar_stock" class="btn btn-primary">Atualizar</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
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
    <script src="../../assets/js/main.js"></script>
</body>
</html>