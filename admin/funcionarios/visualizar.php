<?php
session_start();
require_once '../../includes/session.php';
verificarSessao('admin');

require_once '../../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Buscar funcionários
$query = "SELECT u.*, f.cargo, f.telefone, f.data_admissao 
          FROM usuarios u 
          LEFT JOIN funcionarios f ON u.id = f.usuario_id 
          WHERE u.tipo = 'funcionario' 
          ORDER BY u.nome";
$stmt = $db->prepare($query);
$stmt->execute();
$funcionarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Remover funcionário
if (isset($_GET['remover'])) {
    $id = $_GET['remover'];
    
    try {
        $query = "UPDATE usuarios SET status = 'inativo' WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        registrarAtividade("Removeu funcionário ID: $id", 'Funcionários');
        header('Location: visualizar.php?sucesso=1');
        exit();
    } catch(PDOException $e) {
        $erro = "Erro ao remover funcionário: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcionários - Bar Blacknice</title>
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
                    <h2>Funcionários</h2>
                    <div>
                        <span class="me-3"><?php echo $_SESSION['usuario_nome']; ?></span>
                        <a href="../../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                    </div>
                </div>

                <!-- Mensagens -->
                <?php if (isset($_GET['sucesso'])): ?>
                    <div class="alert alert-success">Funcionário removido com sucesso!</div>
                <?php endif; ?>
                
                <?php if (isset($erro)): ?>
                    <div class="alert alert-danger"><?php echo $erro; ?></div>
                <?php endif; ?>

                <!-- Tabela de Funcionários -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5>Lista de Funcionários</h5>
                                <a href="registrar.php" class="btn btn-primary btn-sm">Novo Funcionário</a>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Nome</th>
                                                <th>Email</th>
                                                <th>Cargo</th>
                                                <th>Telefone</th>
                                                <th>Admissão</th>
                                                <th>Status</th>
                                                <th>Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($funcionarios as $func): ?>
                                                <tr>
                                                    <td><?php echo $func['id']; ?></td>
                                                    <td><?php echo htmlspecialchars($func['nome']); ?></td>
                                                    <td><?php echo htmlspecialchars($func['email']); ?></td>
                                                    <td><?php echo htmlspecialchars($func['cargo']); ?></td>
                                                    <td><?php echo htmlspecialchars($func['telefone']); ?></td>
                                                    <td><?php echo $func['data_admissao'] ? date('d/m/Y', strtotime($func['data_admissao'])) : ''; ?></td>
                                                    <td>
                                                        <span class="badge bg-<?php echo $func['status'] == 'ativo' ? 'success' : 'danger'; ?>">
                                                            <?php echo ucfirst($func['status']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#modalFunc<?php echo $func['id']; ?>">
                                                            Ver
                                                        </button>
                                                        <a href="#" class="btn btn-sm btn-warning">Editar</a>
                                                        <a href="?remover=<?php echo $func['id']; ?>" class="btn btn-sm btn-danger" 
                                                           onclick="return confirm('Tem certeza que deseja remover este funcionário?')">
                                                            Remover
                                                        </a>
                                                    </td>
                                                </tr>
                                                
                                                <!-- Modal de Visualização -->
                                                <div class="modal fade" id="modalFunc<?php echo $func['id']; ?>" tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Detalhes do Funcionário</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p><strong>Nome:</strong> <?php echo htmlspecialchars($func['nome']); ?></p>
                                                                <p><strong>Email:</strong> <?php echo htmlspecialchars($func['email']); ?></p>
                                                                <p><strong>Cargo:</strong> <?php echo htmlspecialchars($func['cargo']); ?></p>
                                                                <p><strong>Telefone:</strong> <?php echo htmlspecialchars($func['telefone']); ?></p>
                                                                <p><strong>Data de Admissão:</strong> <?php echo $func['data_admissao'] ? date('d/m/Y', strtotime($func['data_admissao'])) : 'Não informada'; ?></p>
                                                                <p><strong>Status:</strong> <span class="badge bg-<?php echo $func['status'] == 'ativo' ? 'success' : 'danger'; ?>"><?php echo ucfirst($func['status']); ?></span></p>
                                                                <p><strong>Registrado em:</strong> <?php echo date('d/m/Y H:i', strtotime($func['data_criacao'])); ?></p>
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
    </script>
</body>
</html>