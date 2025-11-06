<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cadastro_visitante.php');
    exit;
}

$cpf = isset($_POST['cpf']) ? trim($_POST['cpf']) : '';
$nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';

$erros = [];

if (empty($cpf)) {
    $erros[] = "CPF é obrigatório.";
}

if (empty($nome)) {
    $erros[] = "Nome é obrigatório.";
}

if (empty($email)) {
    $erros[] = "E-mail é obrigatório.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erros[] = "E-mail inválido.";
}

if (!empty($erros)) {
    $erro_msg = implode(' ', $erros);
    $redirect_url = 'cadastro_visitante.php?erro=' . urlencode($erro_msg) . 
                    '&cpf=' . urlencode($cpf) . 
                    '&nome=' . urlencode($nome) . 
                    '&email=' . urlencode($email);
    header("Location: $redirect_url");
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT cpf FROM visitante WHERE cpf = ?");
    $stmt->execute([$cpf]);
    
    if ($stmt->fetch()) {
        $erro_msg = "CPF já cadastrado no sistema.";
        $redirect_url = 'cadastro_visitante.php?erro=' . urlencode($erro_msg) . 
                        '&cpf=' . urlencode($cpf) . 
                        '&nome=' . urlencode($nome) . 
                        '&email=' . urlencode($email);
        header("Location: $redirect_url");
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO visitante (cpf, nome, email) VALUES (?, ?, ?)");
    $stmt->execute([$cpf, $nome, $email]);

    header('Location: cadastro_visitante.php?sucesso=Visitante cadastrado com sucesso!');
    exit;
    
} catch (PDOException $e) {
    $erro_msg = "Erro ao cadastrar visitante: " . $e->getMessage();
    $redirect_url = 'cadastro_visitante.php?erro=' . urlencode($erro_msg) . 
                    '&cpf=' . urlencode($cpf) . 
                    '&nome=' . urlencode($nome) . 
                    '&email=' . urlencode($email);
    header("Location: $redirect_url");
    exit;
}
?>
