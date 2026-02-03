<?php
function verificarSessao($tipoRequerido = null) {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: ../login.php');
        exit();
    }
    
    if ($tipoRequerido && $_SESSION['usuario_tipo'] != $tipoRequerido) {
        header('Location: ../' . $_SESSION['usuario_tipo'] . '/dashboard.php');
        exit();
    }
}

function registrarAtividade($acao, $modulo) {
    if (isset($_SESSION['usuario_id'])) {
        require_once __DIR__ . '/../config/database.php';
        
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "INSERT INTO atividades (usuario_id, acao, modulo) VALUES (:id, :acao, :modulo)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $_SESSION['usuario_id']);
        $stmt->bindParam(':acao', $acao);
        $stmt->bindParam(':modulo', $modulo);
        $stmt->execute();
    }
}
?>