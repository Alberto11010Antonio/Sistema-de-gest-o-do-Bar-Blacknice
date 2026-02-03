<?php
session_start();
require_once '../../includes/session.php';
verificarSessao('funcionario');

require_once '../../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Buscar mesas disponíveis
$query = "SELECT * FROM mesas WHERE status = 'livre' OR status = 'ocupada' ORDER BY numero";
$stmt = $db->prepare($query);
$stmt->execute();
$mesas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Buscar clientes
$query = "SELECT * FROM clientes ORDER BY nome";
$stmt = $db->prepare($query);
$stmt->execute();
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mesa_id = $_POST['mesa_id'];
    $cliente_id = $_POST['cliente_id'];
    
    try {
        // Criar pedido
        $query = "INSERT INTO pedidos (mesa_id, cliente_id, funcionario_id, total, status) 
                  VALUES (:mesa_id, :cliente_id, :funcionario_id, 0, 'aberto')";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':mesa_id', $mesa_id);
        $stmt->bindParam(':cliente_id', $cliente_id);
        $stmt->bindParam(':funcionario_id', $_SESSION['usuario_id']);
        $stmt->execute();
        
        $pedido_id = $db->lastInsertId();
        
        // Atualizar status da mesa
        $query = "UPDATE mesas SET status = 'ocupada' WHERE id = :mesa_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':mesa_id', $mesa_id);
        $stmt->execute();
        
        registrarAtividade("Criou novo pedido #$pedido_id", 'Pedidos');
        
        header("Location: editar.php?id=$pedido_id");
        exit();
        
    } catch(PDOException $e) {
        $erro = "Erro ao criar pedido: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Pedido - Bar Blacknice</title>
    <link rel="stylesheet" href="../../assets/bootstrap/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Novo Pedido</h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($erro)): ?>
                            <div class="alert alert-danger"><?php echo $erro; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="mesa_id" class="form-label">Selecionar Mesa *</label>
                                <select class="form-control" id="mesa_id" name="mesa_id" required>
                                    <option value="">Selecione uma mesa...</option>
                                    <?php foreach ($mesas as $mesa): 
                                        $status_badge = $mesa['status'] == 'livre' ? 'bg-success' : 'bg-danger';
                                    ?>
                                        <option value="<?php echo $mesa['id']; ?>">
                                            Mesa <?php echo $mesa['numero']; ?> 
                                            (Capacidade: <?php echo $mesa['capacidade']; ?> pessoas) - 
                                            <span class="badge <?php echo $status_badge; ?>">
                                                <?php echo ucfirst($mesa['status']); ?>
                                            </span>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="cliente_id" class="form-label">Selecionar Cliente *</label>
                                <select class="form-control" id="cliente_id" name="cliente_id" required>
                                    <option value="">Selecione um cliente...</option>
                                    <?php foreach ($clientes as $cliente): ?>
                                        <option value="<?php echo $cliente['id']; ?>">
                                            <?php echo htmlspecialchars($cliente['nome']); ?> 
                                            (<?php echo $cliente['telefone']; ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">
                                    <a href="../clientes/registrar.php" target="_blank">Registrar novo cliente</a>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="index.php" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Criar Pedido</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>