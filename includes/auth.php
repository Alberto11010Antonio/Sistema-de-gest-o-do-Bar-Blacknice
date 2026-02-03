<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $senha = md5($_POST['senha']);
    
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT * FROM usuarios WHERE email = :email AND senha = :senha AND status = 'ativo'";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':senha', $senha);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_tipo'] = $usuario['tipo'];
        $_SESSION['usuario_email'] = $usuario['email'];
        
        // Registrar atividade
        $query = "INSERT INTO atividades (usuario_id, acao, modulo) VALUES (:id, 'Login no sistema', 'Autenticação')";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $usuario['id']);
        $stmt->execute();
        
        // Redirecionar conforme tipo de usuário
        if ($usuario['tipo'] == 'admin') {
            header('Location: ../admin/dashboard.php');
        } else {
            header('Location: ../funcionario/dashboard.php');
        }
        exit();
    } else {
        header('Location: ../login.php?erro=1');
        exit();
    }
}
?>