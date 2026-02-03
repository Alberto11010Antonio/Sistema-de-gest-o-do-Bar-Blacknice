<?php
session_start();
require_once '../../includes/session.php';
verificarSessao('funcionario');

if (isset($_GET['id'])) {
    require_once '../../config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    
    $mesa_id = $_GET['id'];
    
    try {
        $query = "UPDATE mesas SET status = 'livre' WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $mesa_id);
        $stmt->execute();
        
        registrarAtividade("Liberou mesa ID: $mesa_id", 'Mesas');
        
        echo json_encode(['success' => true]);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'ID da mesa não fornecido']);
}
?>