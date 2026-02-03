<?php
session_start();
require_once '../includes/session.php';
verificarSessao('admin');

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

$query = "SELECT id, numero, localizacao FROM mesas ORDER BY numero";
$stmt = $db->prepare($query);
$stmt->execute();
$mesas = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($mesas);
?>