<?php
class User {
    private $conn;
    private $table = "users";

    public $id;
    public $username;
    public $password;
    public $user_type;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login($username, $password) {
        // Aqui, em um sistema real, buscaríamos o usuário no banco de dados
        // Vamos simular com um usuário admin e um funcionário

        // Exemplo de usuários (em um sistema real, isso viria do banco)
        $users = [
            'admin' => [
                'password' => 'admin123',
                'user_type' => 'admin'
            ],
            'funcionario' => [
                'password' => 'func123',
                'user_type' => 'funcionario'
            ]
        ];

        if (isset($users[$username]) && $users[$username]['password'] == $password) {
            session_start();
            $_SESSION['user_id'] = $username;
            $_SESSION['user_type'] = $users[$username]['user_type'];
            return true;
        }
        return false;
    }
}
?>