<?php
session_start();
require_once '../../includes/session.php';
verificarSessao('admin');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$funcionario_id = $_GET['id'];

require_once '../../config/database.php';
$database = new Database();
$db = $database->getConnection();

try {
    // Não vamos deletar, apenas marcar como inativo
    $query = "UPDATE usuarios SET status = 'inativo' WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $funcionario_id);
    $stmt->execute();

    registrarAtividade("Removeu funcionário ID: $funcionario_id", 'Funcionários');

    header('Location: index.php?sucesso=1');
    exit();
} catch(PDOException $e) {
    header('Location: index.php?erro=1');
    exit();
}
?>