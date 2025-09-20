<?php
class Usuario {
    public $id;
    public $nome;
    public $email;
    public $senha;

    public function __construct($id = null, $nome = null, $email = null, $senha = null) {
        $this->id = $id;
        $this->nome = $nome;
        $this->email = $email;
        $this->senha = $senha;
    }

    public static function autenticar($email, $senha) {
        require __DIR__ . '/../config/conexao.php';
        $sql = "SELECT * FROM usuarios WHERE email = ? AND senha = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ss', $email, $senha);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return new Usuario($row['id'], $row['nome'], $row['email'], $row['senha']);
        }
        return null;
    }
}
