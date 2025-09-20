<?php

class Database {
	private static ?PDO $conexao = null;

	public static function getConnection(): PDO{
		try{
			if(self::$conexao === null){
				$host = '127.0.0.1';
				$db = 'agenda';
				$user = 'root';
$senha = 'SENHA_EXATA_QUE_VOCÊ_USOU_NO_PHPMYADMIN';
				$charset = 'utf8mb4';
				$porta = 3306;
				$dsn = "mysql:host=$host;port=$porta;dbname=$db;charset=$charset";
				$options = [
					PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
					PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
					PDO::ATTR_EMULATE_PREPARES => false,
				];
				self::$conexao = new PDO($dsn, $user, $senha, $options);
			}
		}catch (PDOException $e){
			die("Erro de conexão". $e);
		}
		return self::$conexao;
	}
}
