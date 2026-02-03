<?php
session_start();
require_once '../includes/session.php';
require_once '../config/database.php';
verificarSessao('funcionario');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $mesa_id = $data['mesa_id'] ?? $_GET['id'] ?? null;
    
    if (!$mesa_id) {
        echo json_encode(['success' => false, 'message' => 'ID da mesa não fornecido']);
        exit;
    }
    
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        $db->beginTransaction();
        
        // Registrar histórico
        $query_hist = "INSERT INTO mesa_historico (mesa_id, status_anterior, status_novo, funcionario_id, observacao) 
                      SELECT id, status, 'ocupada', :func_id, 'Ocupada via atendimento rápido' 
                      FROM mesas WHERE id = :mesa_id";
        $stmt_hist = $db->prepare($query_hist);
        $stmt_hist->bindParam(':mesa_id', $mesa_id);
        $stmt_hist->bindParam(':func_id', $_SESSION['usuario_id']);
        $stmt_hist->execute();
        
        // Atualizar status da mesa
        $query = "UPDATE mesas SET status = 'ocupada' WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $mesa_id);
        
        if ($stmt->execute()) {
            $db->commit();
            echo json_encode(['success' => true, 'message' => 'Mesa ocupada com sucesso']);
        } else {
            $db->rollBack();
            echo json_encode(['success' => false, 'message' => 'Erro ao ocupar mesa']);
        }
    } catch (PDOException $e) {
        $db->rollBack();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>