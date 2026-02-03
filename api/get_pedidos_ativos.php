<?php
session_start();
require_once '../includes/session.php';
require_once '../config/database.php';
verificarSessao('funcionario');

$database = new Database();
$db = $database->getConnection();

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
                    <a href='pedidos/editar.php?id={$pedido['id']}' class='btn btn-primary'>Ver</a>
                    <button class='btn btn-success' onclick='fecharPedido({$pedido['id']})'>Fechar</button>
                </div>
            </td>
          </tr>";
}
?>