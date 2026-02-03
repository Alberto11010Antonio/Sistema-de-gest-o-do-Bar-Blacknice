<?php
session_start();
require_once '../../includes/session.php';
verificarSessao('funcionario');

require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tipo = $_POST['tipo'];
    $cliente_id = !empty($_POST['cliente_id']) ? $_POST['cliente_id'] : NULL;
    $observacoes = $_POST['observacoes'];

    $database = new Database();
    $db = $database->getConnection();

    // Criar pedido
    $query = "INSERT INTO pedidos (cliente_id, tipo, observacoes, status, data_pedido) 
              VALUES (:cliente_id, :tipo, :observacoes, 'aberto', NOW())";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':cliente_id', $cliente_id);
    $stmt->bindParam(':tipo', $tipo);
    $stmt->bindParam(':observacoes', $observacoes);
    
    if ($stmt->execute()) {
        $pedido_id = $db->lastInsertId();
        header("Location: editar.php?id=" . $pedido_id);
        exit();
    } else {
        // Em caso de erro, redirecionar de volta com mensagem de erro
        $_SESSION['erro'] = "Erro ao criar pedido.";
        header("Location:../funcionario/dashboard.php");
        exit();
    }
} else {
    header("Location: ../funcionario/dashboard.php");
    exit();
}