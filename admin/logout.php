<?php
session_start();

// Registrar atividade de logout
if (isset($_SESSION['usuario_id'])) {
    require_once '../config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "INSERT INTO atividades (usuario_id, acao, modulo) VALUES (:id, 'Logout do sistema', 'Autenticação')";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $_SESSION['usuario_id']);
    $stmt->execute();
}

// Destruir sessão
session_destroy();

// Redirecionar para login
header('Location: ../login.php');
exit();
?>