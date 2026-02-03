<?php
session_start();
require_once '../../includes/session.php';
verificarSessao('funcionario');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once '../../config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    
    $reserva_id = $_POST['reserva_id'];
    $mesa_id = $_POST['mesa_id'];
    
    try {
        // Atualizar status da reserva
        $query = "UPDATE reservas SET status = 'cancelada' WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $reserva_id);
        $stmt->execute();
        
        // Liberar mesa
        $query = "UPDATE mesas SET status = 'livre' WHERE id = :mesa_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':mesa_id', $mesa_id);
        $stmt->execute();
        
        registrarAtividade("Cancelou reserva ID: $reserva_id", 'Mesas');
        
        echo json_encode(['success' => true]);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método inválido']);
}
?>