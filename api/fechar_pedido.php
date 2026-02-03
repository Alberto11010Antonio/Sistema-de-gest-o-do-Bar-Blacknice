<?php
session_start();
require_once '../includes/session.php';
require_once '../config/database.php';
verificarSessao('funcionario');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $pedido_id = $data['pedido_id'] ?? $_GET['id'] ?? null;
    
    if (!$pedido_id) {
        echo json_encode(['success' => false, 'message' => 'ID do pedido não fornecido']);
        exit;
    }
    
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        $query = "UPDATE pedidos SET status = 'fechado', pago = 1 WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $pedido_id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Pedido fechado com sucesso']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao fechar pedido']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>