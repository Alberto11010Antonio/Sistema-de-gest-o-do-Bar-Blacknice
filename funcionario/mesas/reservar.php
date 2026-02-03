<?php
session_start();
require_once '../../includes/session.php';
verificarSessao('funcionario');

require_once '../../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Buscar mesas disponíveis
$query = "SELECT * FROM mesas WHERE status = 'livre' ORDER BY numero";
$stmt = $db->prepare($query);
$stmt->execute();
$mesas_disponiveis = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Buscar clientes
$query = "SELECT * FROM clientes ORDER BY nome";
$stmt = $db->prepare($query);
$stmt->execute();
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Processar reserva
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cliente_id = $_POST['cliente_id'];
    $mesa_id = $_POST['mesa_id'];
    $data_reserva = $_POST['data_reserva'];
    $hora = $_POST['hora'];
    $pessoas = $_POST['pessoas'];
    $observacoes = $_POST['observacoes'];
    
    try {
        // Verificar disponibilidade da mesa
        $query = "SELECT * FROM reservas WHERE mesa_id = :mesa_id AND data_reserva = :data_reserva AND hora = :hora AND status != 'cancelada'";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':mesa_id', $mesa_id);
        $stmt->bindParam(':data_reserva', $data_reserva);
        $stmt->bindParam(':hora', $hora);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $erro = "Esta mesa já está reservada para este horário!";
        } else {
            // Criar reserva
            $query = "INSERT INTO reservas (cliente_id, mesa_id, data_reserva, hora, pessoas, observacoes) 
                      VALUES (:cliente_id, :mesa_id, :data_reserva, :hora, :pessoas, :observacoes)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':cliente_id', $cliente_id);
            $stmt->bindParam(':mesa_id', $mesa_id);
            $stmt->bindParam(':data_reserva', $data_reserva);
            $stmt->bindParam(':hora', $hora);
            $stmt->bindParam(':pessoas', $pessoas);
            $stmt->bindParam(':observacoes', $observacoes);
            $stmt->execute();
            
            // Atualizar status da mesa
            $query = "UPDATE mesas SET status = 'reservada' WHERE id = :mesa_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':mesa_id', $mesa_id);
            $stmt->execute();
            
            registrarAtividade("Reservou mesa ID: $mesa_id para " . date('d/m/Y', strtotime($data_reserva)), 'Mesas');
            
            $sucesso = "Mesa reservada com sucesso!";
            
            // Atualizar lista de mesas disponíveis
            $query = "SELECT * FROM mesas WHERE status = 'livre' ORDER BY numero";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $mesas_disponiveis = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch(PDOException $e) {
        $erro = "Erro ao reservar mesa: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservar Mesa - Bar Blacknice</title>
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
            cursor: pointer;
            border: 2px solid transparent;
        }
        .mesa-card:hover {
            transform: translateY(-5px);
            border-color: #1e3a8a;
        }
        .mesa-card.selected {
            border-color: #28a745;
            background-color: #f8fff9;
        }
        .mesa-livre { border-left: 5px solid #28a745; }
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
                    <h2>Reservar Mesa</h2>
                    <div>
                        <span class="me-3"><?php echo $_SESSION['usuario_nome']; ?></span>
                        <a href="../../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                    </div>
                </div>

                <!-- Mensagens -->
                <?php if (isset($sucesso)): ?>
                    <div class="alert alert-success"><?php echo $sucesso; ?></div>
                <?php endif; ?>
                
                <?php if (isset($erro)): ?>
                    <div class="alert alert-danger"><?php echo $erro; ?></div>
                <?php endif; ?>

                <!-- Formulário de Reserva -->
                <div class="row mt-4">
                    <div class="col-md-8">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5>Dados da Reserva</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="" id="formReserva">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="cliente_id" class="form-label">Cliente *</label>
                                            <select class="form-control" id="cliente_id" name="cliente_id" required>
                                                <option value="">Selecione um cliente...</option>
                                                <?php foreach ($clientes as $cliente): ?>
                                                    <option value="<?php echo $cliente['id']; ?>">
                                                        <?php echo htmlspecialchars($cliente['nome']); ?> 
                                                        (<?php echo htmlspecialchars($cliente['telefone']); ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <div class="form-text">
                                                <a href="../clientes/registrar.php" target="_blank">Registrar novo cliente</a>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="pessoas" class="form-label">Número de Pessoas *</label>
                                            <input type="number" class="form-control" id="pessoas" name="pessoas" min="1" max="20" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="data_reserva" class="form-label">Data *</label>
                                            <input type="date" class="form-control" id="data_reserva" name="data_reserva" 
                                                   min="<?php echo date('Y-m-d'); ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="hora" class="form-label">Hora *</label>
                                            <input type="time" class="form-control" id="hora" name="hora" 
                                                   min="18:00" max="02:00" required>
                                            <div class="form-text">Horário: 18:00 às 02:00</div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="observacoes" class="form-label">Observações</label>
                                        <textarea class="form-control" id="observacoes" name="observacoes" rows="2"></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="mesa_id" class="form-label">Mesa Selecionada *</label>
                                        <input type="hidden" id="mesa_id" name="mesa_id" required>
                                        <div id="mesaSelecionada" class="text-muted">Nenhuma mesa selecionada</div>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">Confirmar Reserva</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Mesas Disponíveis -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5>Mesas Disponíveis</h5>
                                <small class="text-muted">Clique para selecionar</small>
                            </div>
                            <div class="card-body">
                                <div class="row" id="listaMesas">
                                    <?php foreach ($mesas_disponiveis as $mesa): ?>
                                        <div class="col-6 mb-3">
                                            <div class="card mesa-card mesa-livre" 
                                                 data-mesa-id="<?php echo $mesa['id']; ?>"
                                                 data-mesa-numero="<?php echo $mesa['numero']; ?>"
                                                 data-mesa-capacidade="<?php echo $mesa['capacidade']; ?>">
                                                <div class="card-body text-center">
                                                    <h5 class="card-title">Mesa <?php echo $mesa['numero']; ?></h5>
                                                    <p class="card-text">
                                                        <small>Capacidade: <?php echo $mesa['capacidade']; ?> pessoas</small><br>
                                                        <small><?php echo $mesa['localizacao']; ?></small>
                                                    </p>
                                                    <span class="badge bg-success">Disponível</span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                    
                                    <?php if (empty($mesas_disponiveis)): ?>
                                        <div class="col-12">
                                            <div class="alert alert-warning">
                                                Nenhuma mesa disponível para reserva.
                                            </div>
                                        </div>
                                    <?php endif; ?>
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
        
        // Selecionar mesa
        document.addEventListener('DOMContentLoaded', function() {
            const mesaCards = document.querySelectorAll('.mesa-card');
            const mesaIdInput = document.getElementById('mesa_id');
            const mesaSelecionadaDiv = document.getElementById('mesaSelecionada');
            const pessoasInput = document.getElementById('pessoas');
            
            let mesaSelecionada = null;
            
            mesaCards.forEach(card => {
                card.addEventListener('click', function() {
                    // Remover seleção anterior
                    if (mesaSelecionada) {
                        mesaSelecionada.classList.remove('selected');
                    }
                    
                    // Selecionar nova mesa
                    this.classList.add('selected');
                    mesaSelecionada = this;
                    
                    const mesaId = this.dataset.mesaId;
                    const mesaNumero = this.dataset.mesaNumero;
                    const capacidade = parseInt(this.dataset.mesaCapacidade);
                    
                    // Atualizar campos
                    mesaIdInput.value = mesaId;
                    mesaSelecionadaDiv.innerHTML = `
                        <strong>Mesa ${mesaNumero}</strong><br>
                        <small>Capacidade: ${capacidade} pessoas</small>
                    `;
                    
                    // Atualizar máximo de pessoas
                    pessoasInput.max = capacidade;
                    if (parseInt(pessoasInput.value) > capacidade) {
                        pessoasInput.value = capacidade;
                    }
                });
            });
            
            // Configurar data mínima como hoje
            const hoje = new Date().toISOString().split('T')[0];
            document.getElementById('data_reserva').min = hoje;
            
            // Validação do formulário
            document.getElementById('formReserva').addEventListener('submit', function(e) {
                if (!mesaIdInput.value) {
                    e.preventDefault();
                    alert('Por favor, selecione uma mesa!');
                    return false;
                }
                
                const pessoas = parseInt(pessoasInput.value);
                const capacidade = parseInt(mesaSelecionada ? mesaSelecionada.dataset.mesaCapacidade : 0);
                
                if (pessoas > capacidade) {
                    e.preventDefault();
                    alert(`A mesa selecionada suporta apenas ${capacidade} pessoas!`);
                    return false;
                }
                
                return true;
            });
        });
    </script>
</body>
</html>