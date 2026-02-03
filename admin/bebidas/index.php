<?php
session_start();
require_once '../../includes/session.php';
verificarSessao('admin');

require_once '../../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Buscar bebidas
$query = "SELECT b.*, c.nome as categoria_nome 
          FROM bebidas b 
          LEFT JOIN categorias_bebidas c ON b.categoria_id = c.id 
          ORDER BY b.nome";
$stmt = $db->prepare($query);
$stmt->execute();
$bebidas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bebidas - Bar Blacknice</title>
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
        .stock-baixo { color: #dc3545; font-weight: bold; }
        .stock-medio { color: #ffc107; font-weight: bold; }
        .stock-bom { color: #28a745; font-weight: bold; }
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
                    <h2>Bebidas</h2>
                    <div>
                        <span class="me-3"><?php echo $_SESSION['usuario_nome']; ?></span>
                        <a href="../../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                    </div>
                </div>

                <!-- Tabela de Bebidas -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5>Lista de Bebidas</h5>
                                <div>
                                    <a href="adicionar.php" class="btn btn-primary btn-sm">Adicionar Bebida</a>
                                    <a href="editar.php" class="btn btn-warning btn-sm">Editar</a>
                                    <a href="remover.php" class="btn btn-danger btn-sm">Remover</a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover" id="tabelaBebidas">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Nome</th>
                                                <th>Marca</th>
                                                <th>Categoria</th>
                                                <th>Preço</th>
                                                <th>Stock</th>
                                                <th>Unidade</th>
                                                <th>Status Stock</th>
                                                <th>Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($bebidas as $bebida): 
                                                $stock_class = '';
                                                if ($bebida['stock'] <= 10) {
                                                    $stock_class = 'stock-baixo';
                                                } elseif ($bebida['stock'] <= 20) {
                                                    $stock_class = 'stock-medio';
                                                } else {
                                                    $stock_class = 'stock-bom';
                                                }
                                            ?>
                                                <tr>
                                                    <td><?php echo $bebida['id']; ?></td>
                                                    <td><?php echo htmlspecialchars($bebida['nome']); ?></td>
                                                    <td><?php echo htmlspecialchars($bebida['marca']); ?></td>
                                                    <td><?php echo htmlspecialchars($bebida['categoria_nome']); ?></td>
                                                    <td><?php echo number_format($bebida['preco'], 2, ',', '.'); ?>kz</td>
                                                    <td class="<?php echo $stock_class; ?>"><?php echo $bebida['stock']; ?></td>
                                                    <td><?php echo $bebida['unidade_medida']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($bebida['stock'] <= 10) {
                                                            echo '<span class="badge bg-danger">Baixo</span>';
                                                        } elseif ($bebida['stock'] <= 20) {
                                                            echo '<span class="badge bg-warning">Médio</span>';
                                                        } else {
                                                            echo '<span class="badge bg-success">Bom</span>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#modalBebida<?php echo $bebida['id']; ?>">
                                                            Ver
                                                        </button>
                                                        <a href="editar.php?id=<?php echo $bebida['id']; ?>" class="btn btn-sm btn-warning">Editar</a>
                                                        <a href="remover.php?id=<?php echo $bebida['id']; ?>" class="btn btn-sm btn-danger">Remover</a>
                                                    </td>
                                                </tr>
                                                
                                                <!-- Modal de Visualização -->
                                                <div class="modal fade" id="modalBebida<?php echo $bebida['id']; ?>" tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Detalhes da Bebida</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p><strong>Nome:</strong> <?php echo htmlspecialchars($bebida['nome']); ?></p>
                                                                <p><strong>Marca:</strong> <?php echo htmlspecialchars($bebida['marca']); ?></p>
                                                                <p><strong>Categoria:</strong> <?php echo htmlspecialchars($bebida['categoria_nome']); ?></p>
                                                                <p><strong>Preço:</strong> <?php echo number_format($bebida['preco'], 2, ',', '.'); ?>kz</p>
                                                                <p><strong>Stock:</strong> <?php echo $bebida['stock']; ?> <?php echo $bebida['unidade_medida']; ?></p>
                                                                <p><strong>Descrição:</strong> <?php echo htmlspecialchars($bebida['descricao']); ?></p>
                                                                <p><strong>Registrado em:</strong> <?php echo date('d/m/Y H:i', strtotime($bebida['data_registro'])); ?></p>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                                                            </div>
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
        
        // Pesquisa na tabela
        document.addEventListener('DOMContentLoaded', function() {
            const tabela = document.getElementById('tabelaBebidas');
            const linhas = tabela.getElementsByTagName('tr');
            
            // Adicionar campo de busca
            const header = tabela.parentElement.parentElement;
            const searchDiv = document.createElement('div');
            searchDiv.className = 'mb-3';
            searchDiv.innerHTML = '<input type="text" class="form-control" id="searchBebidas" placeholder="Pesquisar bebidas...">';
            header.parentElement.insertBefore(searchDiv, header);
            
            document.getElementById('searchBebidas').addEventListener('keyup', function() {
                const termo = this.value.toLowerCase();
                
                for (let i = 1; i < linhas.length; i++) {
                    const linha = linhas[i];
                    const texto = linha.textContent.toLowerCase();
                    
                    if (texto.includes(termo)) {
                        linha.style.display = '';
                    } else {
                        linha.style.display = 'none';
                    }
                }
            });
        });
    </script>
</body>
</html>