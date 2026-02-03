<?php
session_start();
require_once '../../includes/session.php';
verificarSessao('funcionario');

require_once '../../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Buscar pedidos ativos
$query = "SELECT p.*, m.numero as mesa_numero, c.nome as cliente_nome
          FROM pedidos p
          LEFT JOIN mesas m ON p.mesa_id = m.id
          LEFT JOIN clientes c ON p.cliente_id = c.id
          WHERE p.status = 'aberto'
          ORDER BY p.data_pedido DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$pedidos_ativos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Buscar pedidos recentes (últimas 24 horas)
$query = "SELECT p.*, m.numero as mesa_numero, c.nome as cliente_nome
          FROM pedidos p
          LEFT JOIN mesas m ON p.mesa_id = m.id
          LEFT JOIN clientes c ON p.cliente_id = c.id
          WHERE p.data_pedido >= DATE_SUB(NOW(), INTERVAL 1 DAY)
          ORDER BY p.data_pedido DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$pedidos_recentes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calcular total do dia
$query = "SELECT SUM(total) as total_dia FROM pedidos 
          WHERE DATE(data_pedido) = CURDATE() AND status = 'fechado'";
$stmt = $db->prepare($query);
$stmt->execute();
$total_dia = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos - Bar Blacknice</title>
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
        .pedido-card {
            transition: transform 0.3s;
            margin-bottom: 15px;
        }
        .pedido-card:hover {
            transform: translateY(-3px);
        }
        .status-aberto { border-left: 5px solid #28a745; }
        .status-fechado { border-left: 5px solid #6c757d; }
        .status-cancelado { border-left: 5px solid #dc3545; }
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
                    <h2>Gestão de Pedidos</h2>
                    <div>
                        <span class="me-3"><?php echo $_SESSION['usuario_nome']; ?></span>
                        <a href="../../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                    </div>
                </div>

                <!-- Estatísticas -->
                <div class="row mt-4">
                    <div class="col-md-4 mb-4">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5 class="card-title">Pedidos Ativos</h5>
                                <h2><?php echo count($pedidos_ativos); ?></h2>
                                <p class="card-text">Em andamento</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-4">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h5 class="card-title">Total Hoje</h5>
                                <h2><?php echo number_format($total_dia['total_dia'] ?? 0, 2, ',', '.'); ?>kz</h2>
                                <p class="card-text">Receita do dia</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-4">
                        <div class="card bg-warning text-dark">
                            <div class="card-body">
                                <h5 class="card-title">Pedidos Recentes</h5>
                                <h2><?php echo count($pedidos_recentes); ?></h2>
                                <p class="card-text">Últimas 24h</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pedidos Ativos -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5>Pedidos Ativos</h5>
                                <a href="novo.php" class="btn btn-primary btn-sm">Novo Pedido</a>
                            </div>
                            <div class="card-body">
                                <?php if (count($pedidos_ativos) > 0): ?>
                                    <div class="row">
                                        <?php foreach ($pedidos_ativos as $pedido): ?>
                                            <div class="col-md-4 mb-3">
                                                <div class="card pedido-card status-aberto">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div>
                                                                <h5 class="card-title">Pedido #<?php echo $pedido['id']; ?></h5>
                                                                <p class="card-text mb-1">
                                                                    <strong>Mesa:</strong> <?php echo $pedido['mesa_numero']; ?><br>
                                                                    <strong>Cliente:</strong> <?php echo htmlspecialchars($pedido['cliente_nome']); ?>
                                                                </p>
                                                                <small class="text-muted">
                                                                    <?php echo date('H:i', strtotime($pedido['data_pedido'])); ?>
                                                                </small>
                                                            </div>
                                                            <div>
                                                                <span class="badge bg-success">Aberto</span>
                                                            </div>
                                                        </div>
                                                        <div class="mt-3">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <span class="h5 mb-0"><?php echo number_format($pedido['total'], 2, ',', '.'); ?>kz</span>
                                                                <div>
                                                                    <a href="editar.php?id=<?php echo $pedido['id']; ?>" 
                                                                       class="btn btn-sm btn-primary">Ver/Editar</a>
                                                                    <a href="fechar.php?id=<?php echo $pedido['id']; ?>" 
                                                                       class="btn btn-sm btn-success" 
                                                                       onclick="return confirm('Fechar este pedido?')">Fechar</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-info">
                                        Nenhum pedido ativo no momento.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pedidos Recentes -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Pedidos Recentes (Últimas 24h)</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Mesa</th>
                                                <th>Cliente</th>
                                                <th>Total</th>
                                                <th>Data/Hora</th>
                                                <th>Status</th>
                                                <th>Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($pedidos_recentes as $pedido): 
                                                $status_badge = '';
                                                switch($pedido['status']) {
                                                    case 'aberto': $status_badge = 'bg-success'; break;
                                                    case 'fechado': $status_badge = 'bg-secondary'; break;
                                                    case 'cancelado': $status_badge = 'bg-danger'; break;
                                                }
                                            ?>
                                                <tr>
                                                    <td>#<?php echo $pedido['id']; ?></td>
                                                    <td><?php echo $pedido['mesa_numero']; ?></td>
                                                    <td><?php echo htmlspecialchars($pedido['cliente_nome']); ?></td>
                                                    <td><?php echo number_format($pedido['total'], 2, ',', '.'); ?>kz</td>
                                                    <td><?php echo date('d/m H:i', strtotime($pedido['data_pedido'])); ?></td>
                                                    <td>
                                                        <span class="badge <?php echo $status_badge; ?>">
                                                            <?php echo ucfirst($pedido['status']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="detalhes.php?id=<?php echo $pedido['id']; ?>" 
                                                           class="btn btn-sm btn-info">Detalhes</a>
                                                        <?php if ($pedido['status'] == 'aberto'): ?>
                                                            <a href="editar.php?id=<?php echo $pedido['id']; ?>" 
                                                               class="btn btn-sm btn-warning">Editar</a>
                                                        <?php endif; ?>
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
        
        // Auto-refresh a cada 30 segundos para pedidos ativos
        setTimeout(function() {
            location.reload();
        }, 30000);
    </script>
</body>
</html>