<?php
class Lista {
    public $id;
    public $titulo;
    public $usuario_id;

    public function __construct($id = null, $titulo = null, $usuario_id = null) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->usuario_id = $usuario_id;
    }

    public static function criar($titulo, $usuario_id) {
        require __DIR__ . '/../config/conexao.php';
        $sql = "INSERT INTO listas (titulo, usuario_id) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('si', $titulo, $usuario_id);
        return $stmt->execute();
    }

    public static function todasDoUsuario($usuario_id) {
        require __DIR__ . '/../config/conexao.php';
        $sql = "SELECT * FROM listas WHERE usuario_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $usuario_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $listas = [];
        while ($row = $result->fetch_assoc()) {
            $listas[] = new Lista($row['id'], $row['titulo'], $row['usuario_id']);
        }
        return $listas;
    }
}
