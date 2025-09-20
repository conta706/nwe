<?php
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $senha = $_POST['senha'] ?? '';
            $usuario = Usuario::autenticar($email, $senha);
            if ($usuario) {
                session_start();
                $_SESSION['usuario'] = $usuario;
                header('Location: /listas');
                exit;
            } else {
                $erro = 'Email ou senha inválidos.';
                require __DIR__ . '/../view/usuarios/login.php';
            }
        } else {
            require __DIR__ . '/../view/usuarios/login.php';
        }
    }
    public function logout() {
        session_start();
        session_destroy();
        header('Location: /login');
        exit;
    }
}
