<?php
session_start();
if (isset($_SESSION['user_id'])) {
    // Redirecionar para o dashboard conforme o tipo de usuário
    if ($_SESSION['user_type'] == 'admin') {
        header('Location: views/admin/index.php');
    } else {
        header('Location: views/funcionario/index.php');
    }
} else {
    header('Location: login.php');
}
exit();
?>