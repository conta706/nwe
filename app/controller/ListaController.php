<?php
require_once __DIR__ . '/../models/Lista.php';

class ListaController {
    public function index() {
        session_start();
        if (!isset($_SESSION['usuario'])) {
            header('Location: /login');
            exit;
        }
        $usuario = $_SESSION['usuario'];
        $listas = Lista::todasDoUsuario($usuario->id);
        require __DIR__ . '/../view/listas/index.php';
    }

    public function create() {
        session_start();
        if (!isset($_SESSION['usuario'])) {
            header('Location: /login');
            exit;
        }
        require __DIR__ . '/../view/listas/create.php';
    }

    public function store() {
        session_start();
        if (!isset($_SESSION['usuario'])) {
            header('Location: /login');
            exit;
        }
        $usuario = $_SESSION['usuario'];
        $titulo = $_POST['titulo'] ?? '';
        if ($titulo) {
            Lista::criar($titulo, $usuario->id);
            header('Location: /listas');
            exit;
        }
        $erro = 'Título obrigatório.';
        require __DIR__ . '/../view/listas/create.php';
    }
}
