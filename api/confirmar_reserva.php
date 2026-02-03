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
        $query = "UPDATE reservas SET status = 'confirmada' WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $reserva_id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Reserva confirmada com sucesso']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao confirmar reserva']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>