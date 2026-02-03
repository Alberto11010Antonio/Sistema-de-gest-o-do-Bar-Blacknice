<?php
session_start();
include_once '../config/database.php';
include_once '../models/User.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);

if ($_GET['action'] == 'login') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Verificar as credenciais
    if ($user->login($username, $password)) {
        // Redirecionar conforme o tipo de usuário
        if ($_SESSION['user_type'] == 'admin') {
            header('Location: ../views/admin/index.php');
        } else {
            header('Location: ../views/funcionario/index.php');
        }
    } else {
        // Se falhar, redirecionar de volta para o login com mensagem de erro
        header('Location: ../login.php?error=1');
    }
} elseif ($_GET['action'] == 'logout') {
    session_destroy();
    header('Location: ../login.php');
}
?>