<?php
session_start();
require_once '../../includes/session.php';
verificarSessao('admin');

require_once '../../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Configuração de paginação
$pagina_atual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$resultados_por_pagina = 10;
$offset = ($pagina_atual - 1) * $resultados_por_pagina;

// Buscar total de funcionários
$query_total = "SELECT COUNT(*) as total FROM usuarios WHERE tipo = 'funcionario'";
$stmt_total = $db->prepare($query_total);
$stmt_total->execute();
$total_funcionarios = $stmt_total->fetch(PDO::FETCH_ASSOC)['total'];
$total_paginas = ceil($total_funcionarios / $resultados_por_pagina);

// Buscar funcionários com paginação
$query = "SELECT u.*, f.cargo, f.telefone, f.data_admissao 
          FROM usuarios u 
          LEFT JOIN funcionarios f ON u.id = f.usuario_id 
          WHERE u.tipo = 'funcionario' 
          ORDER BY u.nome 
          LIMIT :offset, :limit";
$stmt = $db->prepare($query);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':limit', $resultados_por_pagina, PDO::PARAM_INT);
$stmt->execute();
$funcionarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Filtrar por status se solicitado
if (isset($_GET['status'])) {
    $status = $_GET['status'];
    $query = "SELECT u.*, f.cargo, f.telefone, f.data_admissao 
              FROM usuarios u 
              LEFT JOIN funcionarios f ON u.id = f.usuario_id 
              WHERE u.tipo = 'funcionario' AND u.status = :status
              ORDER BY u.nome";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':status', $status);
    $stmt->execute();
    $funcionarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Exportar para Excel
if (isset($_GET['exportar']) && $_GET['exportar'] == 'excel') {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="funcionarios_' . date('Y-m-d') . '.xls"');
    
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Nome</th><th>Email</th><th>Cargo</th><th>Telefone</th><th>Admissão</th><th>Status</th></tr>";
    
    $query = "SELECT u.*, f.cargo, f.telefone, f.data_admissao 
              FROM usuarios u 
              LEFT JOIN funcionarios f ON u.id = f.usuario_id 
              WHERE u.tipo = 'funcionario' 
              ORDER BY u.nome";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $funcionarios_export = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($funcionarios_export as $func) {
        echo "<tr>";
        echo "<td>" . $func['id'] . "</td>";
        echo "<td>" . htmlspecialchars($func['nome']) . "</td>";
        echo "<td>" . htmlspecialchars($func['email']) . "</td>";
        echo "<td>" . htmlspecialchars($func['cargo']) . "</td>";
        echo "<td>" . htmlspecialchars($func['telefone']) . "</td>";
        echo "<td>" . ($func['data_admissao'] ? date('d/m/Y', strtotime($func['data_admissao'])) : '') . "</td>";
        echo "<td>" . ucfirst($func['status']) . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    exit();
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
        .status-ativo { color: #28a745; }
        .status-inativo { color: #dc3545; }
        .action-buttons .btn {
            padding: 2px 8px;
            font-size: 0.85rem;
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
                    <h2>Gestão de Funcionários</h2>
                    <div>
                        <span class="me-3"><?php echo $_SESSION['usuario_nome']; ?></span>
                        <a href="../../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                    </div>
                </div>

                <!-- Estatísticas -->
                <div class="row mt-4">
                    <div class="col-md-3 mb-4">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5 class="card-title">Total Funcionários</h5>
                                <h2><?php echo $total_funcionarios; ?></h2>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h5 class="card-title">Ativos</h5>
                                <h2>
                                    <?php 
                                    $query = "SELECT COUNT(*) as ativos FROM usuarios WHERE tipo = 'funcionario' AND status = 'ativo'";
                                    $stmt = $db->prepare($query);
                                    $stmt->execute();
                                    echo $stmt->fetch(PDO::FETCH_ASSOC)['ativos'];
                                    ?>
                                </h2>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card bg-warning text-dark">
                            <div class="card-body">
                                <h5 class="card-title">Inativos</h5>
                                <h2>
                                    <?php 
                                    $query = "SELECT COUNT(*) as inativos FROM usuarios WHERE tipo = 'funcionario' AND status = 'inativo'";
                                    $stmt = $db->prepare($query);
                                    $stmt->execute();
                                    echo $stmt->fetch(PDO::FETCH_ASSOC)['inativos'];
                                    ?>
                                </h2>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h5 class="card-title">Último Registro</h5>
                                <h6>
                                    <?php 
                                    $query = "SELECT nome FROM usuarios WHERE tipo = 'funcionario' ORDER BY id DESC LIMIT 1";
                                    $stmt = $db->prepare($query);
                                    $stmt->execute();
                                    $ultimo = $stmt->fetch(PDO::FETCH_ASSOC);
                                    echo $ultimo ? htmlspecialchars($ultimo['nome']) : 'Nenhum';
                                    ?>
                                </h6>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filtros e Ações -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3 mb-2">
                                        <a href="registrar.php" class="btn btn-primary w-100">
                                            <i class="bi bi-person-plus"></i> Novo Funcionário
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary w-100 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                <i class="bi bi-filter"></i> Filtrar por Status
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="index.php">Todos</a></li>
                                                <li><a class="dropdown-item" href="index.php?status=ativo">Ativos</a></li>
                                                <li><a class="dropdown-item" href="index.php?status=inativo">Inativos</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <a href="index.php?exportar=excel" class="btn btn-success w-100">
                                            <i class="bi bi-file-earmark-excel"></i> Exportar Excel
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <button class="btn btn-info w-100" onclick="gerarRelatorioPDF()">
                                            <i class="bi bi-file-earmark-pdf"></i> Gerar PDF
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabela de Funcionários -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Lista de Funcionários</h5>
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
                                                    <td>
                                                        <strong><?php echo htmlspecialchars($func['nome']); ?></strong><br>
                                                        <small class="text-muted">ID: <?php echo $func['id']; ?></small>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($func['email']); ?></td>
                                                    <td><?php echo htmlspecialchars($func['cargo']); ?></td>
                                                    <td><?php echo htmlspecialchars($func['telefone']); ?></td>
                                                    <td><?php echo $func['data_admissao'] ? date('d/m/Y', strtotime($func['data_admissao'])) : 'Não informada'; ?></td>
                                                    <td>
                                                        <span class="badge bg-<?php echo $func['status'] == 'ativo' ? 'success' : 'danger'; ?>">
                                                            <?php echo ucfirst($func['status']); ?>
                                                        </span>
                                                    </td>
                                                    <td class="action-buttons">
                                                        <div class="btn-group" role="group">
                                                            <button type="button" class="btn btn-sm btn-info" 
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#modalDetalhes<?php echo $func['id']; ?>">
                                                                <i class="bi bi-eye"></i>
                                                            </button>
                                                            <a href="editar.php?id=<?php echo $func['id']; ?>" 
                                                               class="btn btn-sm btn-warning">
                                                                <i class="bi bi-pencil"></i>
                                                            </a>
                                                            <a href="remover.php?id=<?php echo $func['id']; ?>" 
                                                               class="btn btn-sm btn-danger"
                                                               onclick="return confirm('Tem certeza que deseja <?php echo $func['status'] == 'ativo' ? 'desativar' : 'ativar'; ?> este funcionário?')">
                                                                <i class="bi bi-<?php echo $func['status'] == 'ativo' ? 'x-circle' : 'check-circle'; ?>"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Paginação -->
                                <?php if ($total_paginas > 1): ?>
                                <nav aria-label="Paginação">
                                    <ul class="pagination justify-content-center">
                                        <li class="page-item <?php echo $pagina_atual <= 1 ? 'disabled' : ''; ?>">
                                            <a class="page-link" href="index.php?pagina=<?php echo $pagina_atual - 1; ?>">Anterior</a>
                                        </li>
                                        
                                        <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                                            <li class="page-item <?php echo $pagina_atual == $i ? 'active' : ''; ?>">
                                                <a class="page-link" href="index.php?pagina=<?php echo $i; ?>"><?php echo $i; ?></a>
                                            </li>
                                        <?php endfor; ?>
                                        
                                        <li class="page-item <?php echo $pagina_atual >= $total_paginas ? 'disabled' : ''; ?>">
                                            <a class="page-link" href="index.php?pagina=<?php echo $pagina_atual + 1; ?>">Próxima</a>
                                        </li>
                                    </ul>
                                </nav>
                                <?php endif; ?>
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

    <!-- Modais de Detalhes -->
    <?php foreach ($funcionarios as $func): ?>
    <div class="modal fade" id="modalDetalhes<?php echo $func['id']; ?>" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalhes do Funcionário</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Informações Pessoais</h6>
                            <p><strong>Nome:</strong> <?php echo htmlspecialchars($func['nome']); ?></p>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($func['email']); ?></p>
                            <p><strong>Telefone:</strong> <?php echo htmlspecialchars($func['telefone']); ?></p>
                        </div>
                        <div class="col-md-6">
                            <h6>Informações Profissionais</h6>
                            <p><strong>Cargo:</strong> <?php echo htmlspecialchars($func['cargo']); ?></p>
                            <p><strong>Data de Admissão:</strong> <?php echo $func['data_admissao'] ? date('d/m/Y', strtotime($func['data_admissao'])) : 'Não informada'; ?></p>
                            <p><strong>Status:</strong> 
                                <span class="badge bg-<?php echo $func['status'] == 'ativo' ? 'success' : 'danger'; ?>">
                                    <?php echo ucfirst($func['status']); ?>
                                </span>
                            </p>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6>Estatísticas</h6>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h5>0</h5>
                                            <small>Pedidos Hoje</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h5>0</h5>
                                            <small>Total Vendas</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h5>0</h5>
                                            <small>Atividades</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <a href="editar.php?id=<?php echo $func['id']; ?>" class="btn btn-primary">Editar</a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <script src="../../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        function atualizarData() {
            const data = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('dataAtual').textContent = data.toLocaleDateString('pt-PT', options);
        }
        atualizarData();
        
        function gerarRelatorioPDF() {
            // Esta função seria implementada com uma biblioteca de PDF
            alert('Funcionalidade de PDF será implementada em breve!');
            // window.open('relatorio_funcionarios.php?tipo=pdf', '_blank');
        }
        
        // Pesquisa em tempo real
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.createElement('input');
            searchInput.type = 'text';
            searchInput.className = 'form-control mb-3';
            searchInput.placeholder = 'Pesquisar funcionários...';
            searchInput.id = 'searchFuncionarios';
            
            const cardHeader = document.querySelector('.card-header');
            cardHeader.appendChild(searchInput);
            
            const tabela = document.querySelector('table');
            const linhas = tabela.getElementsByTagName('tr');
            
            searchInput.addEventListener('keyup', function() {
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