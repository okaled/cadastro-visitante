<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cadastro_visita.php');
    exit;
}

$visitantes = isset($_POST['visitantes']) ? trim($_POST['visitantes']) : '';
$data = isset($_POST['data']) ? trim($_POST['data']) : '';

$erros = [];

if (empty($visitantes)) {
    $erros[] = "Visitante é obrigatório.";
}

if (empty($data)) {
    $erros[] = "Data da visita é obrigatória.";
}

if (!empty($erros)) {
    $erro_msg = implode(' ', $erros);
    $redirect_url = 'cadastro_visita.php?erro=' . urlencode($erro_msg) . 
                    '&visitantes=' . urlencode($visitantes) . 
                    '&data=' . urlencode($data);
    header("Location: $redirect_url");
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT cpf FROM visitante WHERE cpf = ?");
    $stmt->execute([$visitantes]);
    
    if (!$stmt->fetch()) {
        $erro_msg = "Visitante não encontrado no sistema.";
        $redirect_url = 'cadastro_visita.php?erro=' . urlencode($erro_msg) . 
                        '&visitantes=' . urlencode($visitantes) . 
                        '&data=' . urlencode($data);
        header("Location: $redirect_url");
        exit;
    }
    $stmt = $pdo->prepare("INSERT INTO datavisita (visitantes, data) VALUES (?, ?)");
    $stmt->execute([$visitantes, $data]);
    header('Location: cadastro_visita.php?sucesso=Visita cadastrada com sucesso!');
    exit;
    
} catch (PDOException $e) {
    $erro_msg = "Erro ao cadastrar visita: " . $e->getMessage();
    $redirect_url = 'cadastro_visita.php?erro=' . urlencode($erro_msg) . 
                    '&visitantes=' . urlencode($visitantes) . 
                    '&data=' . urlencode($data);
    header("Location: $redirect_url");
    exit;
}
?>
