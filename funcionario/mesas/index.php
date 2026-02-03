<?php
session_start();
require_once '../../includes/session.php';
verificarSessao('funcionario');

require_once '../../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Buscar todas as mesas
$query = "SELECT * FROM mesas ORDER BY numero";
$stmt = $db->prepare($query);
$stmt->execute();
$mesas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Buscar reservas ativas
$query = "SELECT r.*, c.nome as cliente_nome, m.numero as mesa_numero 
          FROM reservas r 
          JOIN clientes c ON r.cliente_id = c.id 
          JOIN mesas m ON r.mesa_id = m.id 
          WHERE r.data_reserva >= CURDATE() AND r.status != 'cancelada'
          ORDER BY r.data_reserva, r.hora";
$stmt = $db->prepare($query);
$stmt->execute();
$reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificar Mesas - Bar Blacknice</title>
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
        .mesa-card {
            transition: transform 0.3s;
            margin-bottom: 20px;
        }
        .mesa-card:hover {
            transform: translateY(-5px);
        }
        .mesa-livre { border-left: 5px solid #28a745; }
        .mesa-ocupada { border-left: 5px solid #dc3545; }
        .mesa-reservada { border-left: 5px solid #ffc107; }
        .status-badge {
            position: absolute;
            top: 10px;
            right: 10px;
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
                    <h2>Verificar Mesas</h2>
                    <div>
                        <span class="me-3"><?php echo $_SESSION['usuario_nome']; ?></span>
                        <a href="../../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                    </div>
                </div>

                <!-- Estatísticas -->
                <div class="row mt-4">
                    <div class="col-md-3 mb-4">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h5 class="card-title">Livre</h5>
                                <h2>
                                    <?php 
                                    $livres = array_filter($mesas, function($m) { return $m['status'] == 'livre'; });
                                    echo count($livres);
                                    ?>
                                </h2>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card bg-danger text-white">
                            <div class="card-body">
                                <h5 class="card-title">Ocupada</h5>
                                <h2>
                                    <?php 
                                    $ocupadas = array_filter($mesas, function($m) { return $m['status'] == 'ocupada'; });
                                    echo count($ocupadas);
                                    ?>
                                </h2>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card bg-warning text-dark">
                            <div class="card-body">
                                <h5 class="card-title">Reservada</h5>
                                <h2>
                                    <?php 
                                    $reservadas = array_filter($mesas, function($m) { return $m['status'] == 'reservada'; });
                                    echo count($reservadas);
                                    ?>
                                </h2>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h5 class="card-title">Total</h5>
                                <h2><?php echo count($mesas); ?></h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lista de Mesas -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5>Status das Mesas</h5>
                                <a href="reservar.php" class="btn btn-primary btn-sm">Nova Reserva</a>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <?php foreach ($mesas as $mesa): 
                                        $status_class = '';
                                        $status_text = '';
                                        $badge_class = '';
                                        
                                        switch ($mesa['status']) {
                                            case 'livre':
                                                $status_class = 'mesa-livre';
                                                $status_text = 'Livre';
                                                $badge_class = 'bg-success';
                                                break;
                                            case 'ocupada':
                                                $status_class = 'mesa-ocupada';
                                                $status_text = 'Ocupada';
                                                $badge_class = 'bg-danger';
                                                break;
                                            case 'reservada':
                                                $status_class = 'mesa-reservada';
                                                $status_text = 'Reservada';
                                                $badge_class = 'bg-warning';
                                                break;
                                        }
                                    ?>
                                        <div class="col-md-3 col-sm-6 mb-3">
                                            <div class="card mesa-card <?php echo $status_class; ?>">
                                                <span class="badge <?php echo $badge_class; ?> status-badge"><?php echo $status_text; ?></span>
                                                <div class="card-body">
                                                    <h5 class="card-title">Mesa <?php echo $mesa['numero']; ?></h5>
                                                    <p class="card-text">
                                                        <strong>Capacidade:</strong> <?php echo $mesa['capacidade']; ?> pessoas<br>
                                                        <strong>Localização:</strong> <?php echo $mesa['localizacao']; ?><br>
                                                        <strong>Status:</strong> <?php echo $status_text; ?>
                                                    </p>
                                                    
                                                    <?php if ($mesa['status'] == 'ocupada'): ?>
                                                        <button class="btn btn-sm btn-success w-100" 
                                                                onclick="liberarMesa(<?php echo $mesa['id']; ?>)">
                                                            Liberar Mesa
                                                        </button>
                                                    <?php elseif ($mesa['status'] == 'reservada'): ?>
                                                        <?php 
                                                        // Buscar informações da reserva
                                                        $query = "SELECT r.*, c.nome as cliente_nome 
                                                                  FROM reservas r 
                                                                  JOIN clientes c ON r.cliente_id = c.id 
                                                                  WHERE r.mesa_id = :mesa_id 
                                                                  AND r.data_reserva >= CURDATE() 
                                                                  AND r.status = 'confirmada'
                                                                  ORDER BY r.data_reserva LIMIT 1";
                                                        $stmt = $db->prepare($query);
                                                        $stmt->bindParam(':mesa_id', $mesa['id']);
                                                        $stmt->execute();
                                                        $reserva_info = $stmt->fetch(PDO::FETCH_ASSOC);
                                                        ?>
                                                        
                                                        <?php if ($reserva_info): ?>
                                                            <div class="alert alert-warning p-2 mt-2">
                                                                <small>
                                                                    <strong>Cliente:</strong> <?php echo htmlspecialchars($reserva_info['cliente_nome']); ?><br>
                                                                    <strong>Data:</strong> <?php echo date('d/m/Y', strtotime($reserva_info['data_reserva'])); ?><br>
                                                                    <strong>Hora:</strong> <?php echo $reserva_info['hora']; ?>
                                                                </small>
                                                            </div>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reservas Futuras -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Reservas Futuras</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Mesa</th>
                                                <th>Cliente</th>
                                                <th>Data</th>
                                                <th>Hora</th>
                                                <th>Pessoas</th>
                                                <th>Status</th>
                                                <th>Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($reservas as $reserva): ?>
                                                <tr>
                                                    <td><?php echo $reserva['mesa_numero']; ?></td>
                                                    <td><?php echo htmlspecialchars($reserva['cliente_nome']); ?></td>
                                                    <td><?php echo date('d/m/Y', strtotime($reserva['data_reserva'])); ?></td>
                                                    <td><?php echo $reserva['hora']; ?></td>
                                                    <td><?php echo $reserva['pessoas']; ?></td>
                                                    <td>
                                                        <span class="badge bg-<?php echo $reserva['status'] == 'confirmada' ? 'success' : 'warning'; ?>">
                                                            <?php echo ucfirst($reserva['status']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-info" 
                                                                onclick="verDetalhesReserva(<?php echo $reserva['id']; ?>)">
                                                            Ver
                                                        </button>
                                                        <button class="btn btn-sm btn-danger" 
                                                                onclick="cancelarReserva(<?php echo $reserva['id']; ?>, <?php echo $reserva['mesa_id']; ?>)">
                                                            Cancelar
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                            
                                            <?php if (empty($reservas)): ?>
                                                <tr>
                                                    <td colspan="7" class="text-center">Nenhuma reserva futura</td>
                                                </tr>
                                            <?php endif; ?>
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
        
        function liberarMesa(mesaId) {
            if (confirm('Tem certeza que deseja liberar esta mesa?')) {
                fetch('liberar_mesa.php?id=' + mesaId)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Mesa liberada com sucesso!');
                            location.reload();
                        } else {
                            alert('Erro ao liberar mesa: ' + data.message);
                        }
                    })
                    .catch(error => {
                        alert('Erro ao liberar mesa: ' + error);
                    });
            }
        }
        
        function cancelarReserva(reservaId, mesaId) {
            if (confirm('Tem certeza que deseja cancelar esta reserva?')) {
                fetch('cancelar_reserva.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'reserva_id=' + reservaId + '&mesa_id=' + mesaId
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Reserva cancelada com sucesso!');
                        location.reload();
                    } else {
                        alert('Erro ao cancelar reserva: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Erro ao cancelar reserva: ' + error);
                });
            }
        }
        
        function verDetalhesReserva(reservaId) {
            // Implementar modal com detalhes da reserva
            alert('Detalhes da reserva ID: ' + reservaId);
        }
    </script>
</body>
</html>