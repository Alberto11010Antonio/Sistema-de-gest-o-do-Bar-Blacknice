<?php
session_start();
require_once '../includes/session.php';
verificarSessao('funcionario');
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcionário - Bar Blacknice</title>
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
        .mesa-card {
            transition: transform 0.3s;
            cursor: pointer;
        }
        .mesa-card:hover {
            transform: translateY(-5px);
        }
        .mesa-livre { border-left: 5px solid #28a745; }
        .mesa-ocupada { border-left: 5px solid #dc3545; }
        .mesa-reservada { border-left: 5px solid #ffc107; }
        .quick-action-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            transition: all 0.3s;
        }
        .quick-action-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .status-badge {
            font-size: 0.75rem;
            padding: 3px 8px;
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
                        <img src="../assets/img/log.png" alt="Logo" class="img-fluid mb-3" style="max-width: 120px;">
                        <h5>Bar Blacknice</h5>
                        <small>Painel Funcionário</small>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li><a href="dashboard.php" class="active"><i class="bi bi-speedometer2"></i>Inicio</a></li>
                        <li><a href="atendimento_rapido.php"><i class="bi bi-lightning"></i> Atendimento Rápido</a></li>
                        <li><a href="clientes/registrar.php"><i class="bi bi-person-plus"></i> Registrar Cliente</a></li>
                        <li><a href="bebidas/catalogo.php"><i class="bi bi-cup-straw"></i> Catálogo Bebidas</a></li>
                        <li><a href="pedidos/index.php"><i class="bi bi-cart"></i> Pedidos</a></li>
                        <li><a href="mesas/index.php"><i class="bi bi-table"></i> Verificar Mesas</a></li>
                        <li><a href="mesas/reservar.php"><i class="bi bi-calendar-check"></i> Reservar Mesa</a></li>
                        <li><a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Sair</a></li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <!-- Header -->
                <div class="content-header d-flex justify-content-between align-items-center py-3">
                    <h2>Painel Funcionário</h2>
                    <div>
                        <span class="me-3"><?php echo $_SESSION['usuario_nome']; ?></span>
                        <a href="../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                    </div>
                </div>

                <!-- Ações Rápidas -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5><i class="bi bi-lightning me-2"></i>Atendimento Rápido</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <a href="atendimento_rapido.php" class="card text-decoration-none quick-action-btn p-3 text-center">
                                            <i class="bi bi-plus-circle display-4 mb-2"></i>
                                            <h6>Novo Pedido Rápido</h6>
                                            <small class="text-light">Criar pedido em 2 cliques</small>
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="clientes/registrar.php" class="card text-decoration-none quick-action-btn p-3 text-center" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                            <i class="bi bi-person-plus display-4 mb-2"></i>
                                            <h6>Cliente Novo</h6>
                                            <small class="text-light">Registrar cliente rápido</small>
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="mesas/reservar.php" class="card text-decoration-none quick-action-btn p-3 text-center" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                                            <i class="bi bi-calendar-plus display-4 mb-2"></i>
                                            <h6>Nova Reserva</h6>
                                            <small class="text-light">Reservar mesa rápida</small>
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <button class="card text-decoration-none quick-action-btn p-3 text-center w-100" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);" onclick="fecharContaRapida()">
                                            <i class="bi bi-cash-stack display-4 mb-2"></i>
                                            <h6>Fechar Conta</h6>
                                            <small class="text-light">Finalizar atendimento</small>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status das Mesas -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5>Status das Mesas</h5>
                                    <div>
                                        <button class="btn btn-sm btn-outline-primary me-2" onclick="atualizarMesas()">
                                            <i class="bi bi-arrow-clockwise"></i> Atualizar
                                        </button>
                                        <button class="btn btn-sm btn-success" onclick="liberarTodasMesas()">
                                            <i class="bi bi-check-circle"></i> Liberar Todas
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row" id="mesas-container">
                                    <?php
                                    require_once '../config/database.php';
                                    $database = new Database();
                                    $db = $database->getConnection();
                                    
                                    // Contar status das mesas
                                    $query_status = "SELECT status, COUNT(*) as total FROM mesas GROUP BY status";
                                    $stmt_status = $db->prepare($query_status);
                                    $stmt_status->execute();
                                    $status_counts = ['livre' => 0, 'ocupada' => 0, 'reservada' => 0];
                                    while ($row = $stmt_status->fetch(PDO::FETCH_ASSOC)) {
                                        $status_counts[$row['status']] = $row['total'];
                                    }
                                    ?>
                                    
                                    <!-- Status Summary -->
                                    <div class="col-12 mb-3">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="alert alert-success d-flex justify-content-between align-items-center">
                                                    <span><i class="bi bi-check-circle"></i> Livres</span>
                                                    <span class="badge bg-success rounded-pill"><?php echo $status_counts['livre']; ?></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="alert alert-danger d-flex justify-content-between align-items-center">
                                                    <span><i class="bi bi-x-circle"></i> Ocupadas</span>
                                                    <span class="badge bg-danger rounded-pill"><?php echo $status_counts['ocupada']; ?></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="alert alert-warning d-flex justify-content-between align-items-center">
                                                    <span><i class="bi bi-clock"></i> Reservadas</span>
                                                    <span class="badge bg-warning rounded-pill"><?php echo $status_counts['reservada']; ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Mesas -->
                                    <?php
                                    $query = "SELECT * FROM mesas ORDER BY numero";
                                    $stmt = $db->prepare($query);
                                    $stmt->execute();
                                    
                                    while ($mesa = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                        $status_class = '';
                                        $status_text = '';
                                        $acao_btn = '';
                                        
                                        switch ($mesa['status']) {
                                            case 'livre':
                                                $status_class = 'mesa-livre';
                                                $status_text = 'Livre';
                                                $badge_class = 'bg-success';
                                                $acao_btn = '<button class="btn btn-sm btn-success" onclick="ocuparMesa('.$mesa['id'].')">Ocupar</button>';
                                                break;
                                            case 'ocupada':
                                                $status_class = 'mesa-ocupada';
                                                $status_text = 'Ocupada';
                                                $badge_class = 'bg-danger';
                                                $acao_btn = '<button class="btn btn-sm btn-warning" onclick="liberarMesa('.$mesa['id'].')">Liberar</button>';
                                                break;
                                            case 'reservada':
                                                $status_class = 'mesa-reservada';
                                                $status_text = 'Reservada';
                                                $badge_class = 'bg-warning';
                                                $acao_btn = '<button class="btn btn-sm btn-info" onclick="ocuparMesa('.$mesa['id'].')">Ocupar</button>';
                                                break;
                                        }
                                        
                                        echo "<div class='col-md-3 mb-3'>
                                                <div class='card mesa-card $status_class'>
                                                    <div class='card-body'>
                                                        <div class='d-flex justify-content-between align-items-center mb-2'>
                                                            <h5 class='card-title mb-0'>Mesa {$mesa['numero']}</h5>
                                                            <span class='badge $badge_class status-badge'>$status_text</span>
                                                        </div>
                                                        <p class='card-text'>
                                                            <small class='text-muted'>Capacidade: {$mesa['capacidade']} pessoas</small><br>
                                                            <small class='text-muted'>Local: {$mesa['localizacao']}</small>
                                                        </p>
                                                        <div class='d-flex justify-content-between mt-3'>
                                                            $acao_btn
                                                            <a href='atendimento_rapido.php?mesa_id={$mesa['id']}' class='btn btn-sm btn-primary'>Atender</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>";
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pedidos Ativos e Reservas -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Pedidos Ativos</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Mesa</th>
                                                <th>Total</th>
                                                <th>Status</th>
                                                <th>Ação</th>
                                            </tr>
                                        </thead>
                                        <tbody id="pedidos-ativos">
                                            <?php
                                            $query = "SELECT p.*, m.numero as mesa_numero 
                                                     FROM pedidos p 
                                                     JOIN mesas m ON p.mesa_id = m.id 
                                                     WHERE p.status = 'aberto' 
                                                     ORDER BY p.data_pedido DESC LIMIT 5";
                                            $stmt = $db->prepare($query);
                                            $stmt->execute();
                                            
                                            while ($pedido = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                echo "<tr id='pedido-{$pedido['id']}'>
                                                        <td>{$pedido['mesa_numero']}</td>
                                                        <td>{$pedido['total']}kz</td>
                                                        <td><span class='badge bg-warning'>Aberto</span></td>
                                                        <td>
                                                            <div class='btn-group btn-group-sm'>
                                                                <a href='pedidos/editar.php?id={$pedido['id']}' 
                                                                   class='btn btn-primary'>Ver</a>
                                                                <button class='btn btn-success' onclick='fecharPedido({$pedido['id']})'>Fechar</button>
                                                            </div>
                                                        </td>
                                                      </tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Reservas Hoje</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Cliente</th>
                                                <th>Mesa</th>
                                                <th>Hora</th>
                                                <th>Status</th>
                                                <th>Ação</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $hoje = date('Y-m-d');
                                            $query = "SELECT r.*, c.nome as cliente_nome, m.numero as mesa_numero 
                                                     FROM reservas r 
                                                     JOIN clientes c ON r.cliente_id = c.id 
                                                     JOIN mesas m ON r.mesa_id = m.id 
                                                     WHERE r.data_reserva = :hoje 
                                                     ORDER BY r.hora";
                                            $stmt = $db->prepare($query);
                                            $stmt->bindParam(':hoje', $hoje);
                                            $stmt->execute();
                                            
                                            while ($reserva = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                $status_badge = $reserva['status'] == 'confirmada' ? 'bg-success' : 'bg-warning';
                                                $acao_btn = $reserva['status'] == 'confirmada' ? 
                                                    '<button class="btn btn-sm btn-success" onclick="checkinReserva('.$reserva['id'].')">Check-in</button>' :
                                                    '<button class="btn btn-sm btn-warning" onclick="confirmarReserva('.$reserva['id'].')">Confirmar</button>';
                                                
                                                echo "<tr>
                                                        <td>{$reserva['cliente_nome']}</td>
                                                        <td>{$reserva['mesa_numero']}</td>
                                                        <td>{$reserva['hora']}</td>
                                                        <td><span class='badge $status_badge'>{$reserva['status']}</span></td>
                                                        <td>$acao_btn</td>
                                                      </tr>";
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

    <!-- Modal para Fechar Conta -->
    <div class="modal fade" id="fecharContaModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Fechar Conta Rápida</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="fecharContaForm">
                        <div class="mb-3">
                            <label for="mesaSelect" class="form-label">Selecione a Mesa</label>
                            <select class="form-select" id="mesaSelect" required>
                                <option value="">Selecione uma mesa</option>
                                <?php
                                $query_mesas = "SELECT * FROM mesas WHERE status = 'ocupada' ORDER BY numero";
                                $stmt_mesas = $db->prepare($query_mesas);
                                $stmt_mesas->execute();
                                while ($mesa = $stmt_mesas->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<option value='{$mesa['id']}'>Mesa {$mesa['numero']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="valorPago" class="form-label">Valor Pago (kz)</label>
                            <input type="number" class="form-control" id="valorPago" step="0.01" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="confirmarFechamento()">Fechar Conta</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer mt-auto py-3 bg-light" style="margin-left: 25%; width: 75%;">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 text-center">
                    <span class="text-muted">© <?php echo date('Y'); ?> Bar Blacknice - 
                    <span id="dataAtual"><?php echo date('d/m/Y'); ?></span> | 
                    <span id="horaAtual"></span></span>
                </div>
            </div>
        </div>
    </footer>

    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        function atualizarDataHora() {
            const data = new Date();
            document.getElementById('dataAtual').textContent = 
                data.toLocaleDateString('pt-PT', { 
                    weekday: 'long', 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric' 
                });
            document.getElementById('horaAtual').textContent = 
                data.toLocaleTimeString('pt-PT', { hour: '2-digit', minute: '2-digit' });
        }
        
        function fecharContaRapida() {
            const modal = new bootstrap.Modal(document.getElementById('fecharContaModal'));
            modal.show();
        }
        
        function confirmarFechamento() {
            const mesaId = document.getElementById('mesaSelect').value;
            const valorPago = document.getElementById('valorPago').value;
            
            if (!mesaId || !valorPago) {
                alert('Preencha todos os campos!');
                return;
            }
            
            // Enviar requisição para fechar conta
            fetch('api/fechar_conta.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    mesa_id: mesaId,
                    valor_pago: valorPago
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Conta fechada com sucesso!');
                    location.reload();
                } else {
                    alert('Erro: ' + data.message);
                }
            });
        }
        
        function ocuparMesa(mesaId) {
            if (confirm('Deseja ocupar esta mesa?')) {
                fetch('api/ocupar_mesa.php?id=' + mesaId)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        }
                    });
            }
        }
        
        function liberarMesa(mesaId) {
            if (confirm('Deseja liberar esta mesa?')) {
                fetch('api/liberar_mesa.php?id=' + mesaId)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        }
                    });
            }
        }
        
        function liberarTodasMesas() {
            if (confirm('Deseja liberar TODAS as mesas ocupadas?')) {
                fetch('api/liberar_todas_mesas.php')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        }
                    });
            }
        }
        
        function fecharPedido(pedidoId) {
            if (confirm('Deseja fechar este pedido?')) {
                fetch('api/fechar_pedido.php?id=' + pedidoId)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('pedido-' + pedidoId).remove();
                            alert('Pedido fechado com sucesso!');
                        }
                    });
            }
        }
        
        function confirmarReserva(reservaId) {
            if (confirm('Confirmar esta reserva?')) {
                fetch('api/confirmar_reserva.php?id=' + reservaId)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        }
                    });
            }
        }
        
        function checkinReserva(reservaId) {
            if (confirm('Realizar check-in para esta reserva?')) {
                fetch('api/checkin_reserva.php?id=' + reservaId)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        }
                    });
            }
        }
        
        function atualizarMesas() {
            location.reload();
        }
        
        // Atualizar data e hora a cada minuto
        atualizarDataHora();
        setInterval(atualizarDataHora, 60000);
        
        // Atualizar pedidos ativos a cada 30 segundos
        setInterval(() => {
            fetch('../api/get_pedidos_ativos.php')
                .then(response => response.text())
                .then(data => {
                    document.getElementById('pedidos-ativos').innerHTML = data;
                });
        }, 30000);
    </script>
</body>
</html>