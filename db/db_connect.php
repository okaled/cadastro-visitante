<?php
$host = '127.0.0.1';
$port = '3306';
$dbname = 'exercicio';
$username = 'root';
$password = '';

try {
    $dsn = isset($port) ? "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4" : "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}
?>
