<?php
session_start();
require_once '../../includes/session.php';
verificarSessao('funcionario');

require_once '../../config/database.php';
$database = new Database();
$db = $database->getConnection();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$pedido_id = $_GET['id'];

// Buscar pedido
$query = "SELECT p.*, m.numero as mesa_numero, c.nome as cliente_nome, 
                 c.telefone as cliente_telefone, u.nome as funcionario_nome
          FROM pedidos p
          LEFT JOIN mesas m ON p.mesa_id = m.id
          LEFT JOIN clientes c ON p.cliente_id = c.id
          LEFT JOIN usuarios u ON p.funcionario_id = u.id
          WHERE p.id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $pedido_id);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    header('Location: index.php');
    exit();
}

$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

// Buscar itens
$query = "SELECT pi.*, b.nome as bebida_nome, b.marca as bebida_marca, 
                 b.preco as preco_unitario, b.unidade_medida
          FROM pedido_itens pi
          JOIN bebidas b ON pi.bebida_id = b.id
          WHERE pi.pedido_id = :pedido_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':pedido_id', $pedido_id);
$stmt->execute();
$itens = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do Pedido - Bar Blacknice</title>
    <link rel="stylesheet" href="../../assets/bootstrap/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">
        <div class="card">
            <div class="card-header">
                <h4>Detalhes do Pedido #<?php echo $pedido_id; ?></h4>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-4">
                        <p><strong>Mesa:</strong> <?php echo $pedido['mesa_numero']; ?></p>
                        <p><strong>Cliente:</strong> <?php echo htmlspecialchars($pedido['cliente_nome']); ?></p>
                        <p><strong>Telefone:</strong> <?php echo $pedido['cliente_telefone']; ?></p>
                    </div>
                    <div class="col-md-4">
                        <p><strong>Data:</strong> <?php echo date('d/m/Y', strtotime($pedido['data_pedido'])); ?></p>
                        <p><strong>Hora:</strong> <?php echo date('H:i', strtotime($pedido['data_pedido'])); ?></p>
                        <p><strong>Funcionário:</strong> <?php echo htmlspecialchars($pedido['funcionario_nome']); ?></p>
                    </div>
                    <div class="col-md-4">
                        <p><strong>Status:</strong> 
                            <span class="badge bg-<?php 
                                echo $pedido['status'] == 'aberto' ? 'success' : 
                                     ($pedido['status'] == 'fechado' ? 'secondary' : 'danger'); 
                            ?>">
                                <?php echo ucfirst($pedido['status']); ?>
                            </span>
                        </p>
                        <h4 class="text-success">Total: <?php echo number_format($pedido['total'], 2, ',', '.'); ?>kz</h4>
                    </div>
                </div>
                
                <h5>Itens do Pedido</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Bebida</th>
                                <th>Marca</th>
                                <th>Quantidade</th>
                                <th>Preço Unit.</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($itens as $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['bebida_nome']); ?></td>
                                    <td><?php echo htmlspecialchars($item['bebida_marca']); ?></td>
                                    <td><?php echo $item['quantidade']; ?></td>
                                    <td><?php echo number_format($item['preco_unitario'], 2, ',', '.'); ?>kz</td>
                                    <td><?php echo number_format($item['quantidade'] * $item['preco_unitario'], 2, ',', '.'); ?>kz</td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="table-dark">
                                <td colspan="4" class="text-end"><strong>Total:</strong></td>
                                <td><strong><?php echo number_format($pedido['total'], 2, ',', '.'); ?>kz</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4">
                    <a href="index.php" class="btn btn-secondary">Voltar</a>
                    <?php if ($pedido['status'] == 'aberto'): ?>
                        <a href="editar.php?id=<?php echo $pedido_id; ?>" class="btn btn-primary">Editar Pedido</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>