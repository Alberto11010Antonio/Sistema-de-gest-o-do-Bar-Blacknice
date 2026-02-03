<?php
session_start();
require_once '../includes/session.php';
verificarSessao('admin');
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Bar Blacknice</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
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
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 sidebar">
                <div class="position-sticky">
                    <div class="text-center p-3">
                        <img src="../assets/img/log.png" alt="Logotipo" class="img-fluid mb-3" style="max-width: 120px;">
                        <h5>Bar Blacknice</h5>
                        <small>Painel Admin</small>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li><a href="dashboard.php" class="active"><i class="bi bi-speedometer2"></i> Inicio</a></li>
                        <li><a href="funcionarios/index.php"><i class="bi bi-people"></i> Funcionários</a></li>
                        <li><a href="funcionarios/registrar.php"><i class="bi bi-person-plus"></i> Registrar Funcionário</a></li>
                        <li><a href="bebidas/index.php"><i class="bi bi-cup-straw"></i> Bebidas</a></li>
                        <li><a href="bebidas/adicionar.php"><i class="bi bi-plus-circle"></i> Adicionar Bebida</a></li>
                        <li><a href="stock/index.php"><i class="bi bi-box-seam"></i> Stock</a></li>
                        <li><a href="relatorios/index.php"><i class="bi bi-file-earmark-text"></i> Relatórios</a></li>
                        <li><a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Sair</a></li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <!-- Header -->
                <div class="content-header d-flex justify-content-between align-items-center py-3">
                    <h2>Dashboard</h2>
                    <div>
                        <span class="me-3"><?php echo $_SESSION['usuario_nome']; ?></span>
                        <a href="../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                    </div>
                </div>

                <!-- Dashboard Content -->
                <div class="row mt-4">
                    <div class="col-md-3 mb-4">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5 class="card-title">Funcionários</h5>
                                <h2>15</h2>
                                <p class="card-text">Total ativos</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h5 class="card-title">Bebidas</h5>
                                <h2>48</h2>
                                <p class="card-text">Em stock</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card bg-warning text-dark">
                            <div class="card-body">
                                <h5 class="card-title">Pedidos Hoje</h5>
                                <h2>23</h2>
                                <p class="card-text">Em processamento</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h5 class="card-title">Receita</h5>
                                <h2>1500.00kz</h2>
                                <p class="card-text">Este mês</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Atividades Recentes -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Atividades Recentes</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Funcionário</th>
                                                <th>Ação</th>
                                                <th>Data/Hora</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            require_once '../config/database.php';
                                            $database = new Database();
                                            $db = $database->getConnection();
                                            
                                            $query = "SELECT a.*, u.nome FROM atividades a 
                                                     JOIN usuarios u ON a.usuario_id = u.id 
                                                     ORDER BY a.data_hora DESC LIMIT 10";
                                            $stmt = $db->prepare($query);
                                            $stmt->execute();
                                            
                                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                echo "<tr>";
                                                echo "<td>" . htmlspecialchars($row['nome']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['acao']) . "</td>";
                                                echo "<td>" . date('d/m/Y H:i', strtotime($row['data_hora'])) . "</td>";
                                                echo "</tr>";
                                            }
                                            ?>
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

    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        // Atualizar data atual
        function atualizarData() {
            const data = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('dataAtual').textContent = data.toLocaleDateString('pt-PT', options);
        }
        atualizarData();
        setInterval(atualizarData, 60000);
    </script>
</body>
</html>