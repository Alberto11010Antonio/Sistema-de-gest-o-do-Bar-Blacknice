<?php
session_start();
require_once '../../../includes/session.php';
verificarSessao('admin');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    require_once '../../../config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        foreach ($data as $bebida_id => $quantidade) {
            $query = "UPDATE bebidas SET stock = stock + :quantidade WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':quantidade', $quantidade);
            $stmt->bindParam(':id', $bebida_id);
            $stmt->execute();
        }
        
        registrarAtividade("Reposição geral de stock realizada", 'Stock');
        
        echo json_encode(['success' => true]);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>