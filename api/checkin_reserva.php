<?php
session_start();
require_once '../includes/session.php';
require_once '../config/database.php';
verificarSessao('funcionario');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reserva_id = $_GET['id'] ?? null;
    
    if (!$reserva_id) {
        echo json_encode(['success' => false, 'message' => 'ID da reserva não fornecido']);
        exit;
    }
    
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        $db->beginTransaction();
        
        // Fazer check-in
        $query = "UPDATE reservas SET checkin_realizado = 1, hora_checkin = CURRENT_TIME(), funcionario_checkin_id = :func_id WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $reserva_id);
        $stmt->bindParam(':func_id', $_SESSION['usuario_id']);
        $stmt->execute();
        
        // Atualizar status da mesa para ocupada
        $query_mesa = "UPDATE mesas m 
                      JOIN reservas r ON m.id = r.mesa_id 
                      SET m.status = 'ocupada' 
                      WHERE r.id = :id";
        $stmt_mesa = $db->prepare($query_mesa);
        $stmt_mesa->bindParam(':id', $reserva_id);
        $stmt_mesa->execute();
        
        $db->commit();
        echo json_encode(['success' => true, 'message' => 'Check-in realizado com sucesso']);
        
    } catch (PDOException $e) {
        $db->rollBack();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>