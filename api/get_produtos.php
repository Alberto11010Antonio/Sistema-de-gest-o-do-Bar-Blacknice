<?php
session_start();
require_once '../includes/session.php';
verificarSessao('admin');

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

$query = "SELECT id, nome, marca, preco FROM bebidas ORDER BY nome";
$stmt = $db->prepare($query);
$stmt->execute();
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($produtos);
?>