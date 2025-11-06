<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Visitante</title>
    <link rel="stylesheet" href="static/css.css">
</head>
<body>
    <div class="container">
        <h1>Cadastro de Visitante</h1>
        
        <?php
        $erro = isset($_GET['erro']) ? htmlspecialchars($_GET['erro']) : '';
        $cpf = isset($_GET['cpf']) ? htmlspecialchars($_GET['cpf']) : '';
        $nome = isset($_GET['nome']) ? htmlspecialchars($_GET['nome']) : '';
        $email = isset($_GET['email']) ? htmlspecialchars($_GET['email']) : '';
        
        if ($erro): ?>
            <div class="error-message">
                <?php echo $erro; ?>
            </div>
        <?php endif; ?>
        
        <form action="processar_visitante.php" method="POST" class="form-cadastro">
            <div class="form-group">
                <label for="cpf">CPF</label>
                <input type="text" id="cpf" name="cpf" value="<?php echo $cpf; ?>" required maxlength="20" placeholder="Digite seu CPF">
            </div>
            
            <div class="form-group">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" value="<?php echo $nome; ?>" required maxlength="50" placeholder="Digite seu Nome">
            </div>
            
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" value="<?php echo $email; ?>" required maxlength="100" placeholder="Digite seu E-mail">
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-submit">Cadastrar</button>
                <a href="index.html" class="btn-cancel">Cancelar</a>
            </div>
        </form>
    </div>
</body>
<footer>
    <p>&copy; Kauan Kaled</p>
</footer>
</html>
