<?php
session_start();
require_once '../includes/session.php';
require_once '../config/database.php';
verificarSessao('funcionario');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['mesa_id']) || empty($data['valor_pago'])) {
        echo json_encode(['success' => false, 'message' => 'Dados incompletos']);
        exit;
    }
    
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        $db->beginTransaction();
        
        // Buscar pedido aberto da mesa
        $query_pedido = "SELECT id, total FROM pedidos WHERE mesa_id = :mesa_id AND status = 'aberto' LIMIT 1";
        $stmt_pedido = $db->prepare($query_pedido);
        $stmt_pedido->bindParam(':mesa_id', $data['mesa_id']);
        $stmt_pedido->execute();
        
        if ($stmt_pedido->rowCount() === 0) {
            echo json_encode(['success' => false, 'message' => 'Nenhum pedido aberto encontrado para esta mesa']);
            exit;
        }
        
        $pedido = $stmt_pedido->fetch(PDO::FETCH_ASSOC);
        $total = $pedido['total'];
        $valor_pago = $data['valor_pago'];
        $troco = $valor_pago - $total;
        
        if ($troco < 0) {
            echo json_encode(['success' => false, 'message' => 'Valor pago insuficiente']);
            exit;
        }
        
        // Criar transação
        $query_trans = "INSERT INTO transacoes (pedido_id, funcionario_id, valor_total, valor_pago, troco, forma_pagamento) 
                       VALUES (:pedido_id, :func_id, :total, :pago, :troco, 'dinheiro')";
        $stmt_trans = $db->prepare($query_trans);
        $stmt_trans->bindParam(':pedido_id', $pedido['id']);
        $stmt_trans->bindParam(':func_id', $_SESSION['usuario_id']);
        $stmt_trans->bindParam(':total', $total);
        $stmt_trans->bindParam(':pago', $valor_pago);
        $stmt_trans->bindParam(':troco', $troco);
        $stmt_trans->execute();
        
        // Fechar pedido
        $query_fechar = "UPDATE pedidos SET status = 'fechado', pago = 1, forma_pagamento = 'dinheiro' WHERE id = :id";
        $stmt_fechar = $db->prepare($query_fechar);
        $stmt_fechar->bindParam(':id', $pedido['id']);
        $stmt_fechar->execute();
        
        // Liberar mesa
        $query_mesa = "UPDATE mesas SET status = 'livre' WHERE id = :id";
        $stmt_mesa = $db->prepare($query_mesa);
        $stmt_mesa->bindParam(':id', $data['mesa_id']);
        $stmt_mesa->execute();
        
        $db->commit();
        
        echo json_encode([
            'success' => true, 
            'message' => 'Conta fechada com sucesso',
            'data' => [
                'total' => $total,
                'pago' => $valor_pago,
                'troco' => $troco
            ]
        ]);
        
    } catch (PDOException $e) {
        $db->rollBack();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>