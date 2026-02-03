<?php
session_start();
require_once '../includes/session.php';
require_once '../config/database.php';
verificarSessao('funcionario');

$database = new Database();
$db = $database->getConnection();

try {
    $db->beginTransaction();
    
    // Buscar todas as mesas ocupadas
    $query_mesas = "SELECT id FROM mesas WHERE status = 'ocupada'";
    $stmt_mesas = $db->prepare($query_mesas);
    $stmt_mesas->execute();
    $mesas = $stmt_mesas->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($mesas as $mesa) {
        // Registrar histórico
        $query_hist = "INSERT INTO mesa_historico (mesa_id, status_anterior, status_novo, funcionario_id, observacao) 
                      VALUES (:mesa_id, 'ocupada', 'livre', :func_id, 'Liberada em massa via atendimento rápido')";
        $stmt_hist = $db->prepare($query_hist);
        $stmt_hist->bindParam(':mesa_id', $mesa['id']);
        $stmt_hist->bindParam(':func_id', $_SESSION['usuario_id']);
        $stmt_hist->execute();
    }
    
    // Liberar todas as mesas ocupadas (exceto as com reservas confirmadas para hoje)
    $hoje = date('Y-m-d');
    $query = "UPDATE mesas m 
              LEFT JOIN reservas r ON m.id = r.mesa_id AND r.data_reserva = :hoje AND r.status = 'confirmada'
              SET m.status = CASE 
                WHEN r.id IS NOT NULL THEN 'reservada'
                ELSE 'livre'
              END
              WHERE m.status = 'ocupada'";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':hoje', $hoje);
    $stmt->execute();
    
    $db->commit();
    echo json_encode(['success' => true, 'message' => 'Todas as mesas foram liberadas', 'liberadas' => count($mesas)]);
    
} catch (PDOException $e) {
    $db->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>