<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Visita</title>
    <link rel="stylesheet" href="static/css.css">
</head>
<body>
    <div class="container">
        <h1>Cadastro de Visita</h1>
        
        <?php
        require_once 'db/db_connect.php';

        $erro = isset($_GET['erro']) ? htmlspecialchars($_GET['erro']) : '';
        $visitantes = isset($_GET['visitantes']) ? htmlspecialchars($_GET['visitantes']) : '';
        $data = isset($_GET['data']) ? htmlspecialchars($_GET['data']) : '';
        
        if ($erro): ?>
            <div class="error-message">
                <?php echo $erro; ?>
            </div>
        <?php endif; ?>
        
        <?php
        $sucesso = isset($_GET['sucesso']) ? htmlspecialchars($_GET['sucesso']) : '';
        if ($sucesso): ?>
            <div class="success-message">
                <?php echo $sucesso; ?>
            </div>
        <?php endif; ?>
        
        <form action="processar_visita.php" method="POST" class="form-cadastro">
            <div class="form-group">
                <label for="visitantes">Visitante:</label>
                <select id="visitantes" name="visitantes" required>
                    <option value="">Selecione um visitante</option>
                    <?php
                    try {
                        $stmt = $pdo->query("SELECT cpf, nome FROM visitante ORDER BY nome");
                        while ($row = $stmt->fetch()) {
                            $selected = ($visitantes == $row['cpf']) ? 'selected' : '';
                            echo '<option value="' . htmlspecialchars($row['cpf']) . '" ' . $selected . '>' . 
                                 htmlspecialchars($row['nome']) . ' (CPF: ' . htmlspecialchars($row['cpf']) . ')</option>';
                        }
                    } catch (PDOException $e) {
                        echo '<option value="">Erro ao carregar visitantes</option>';
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="data">Data da Visita:</label>
                <input type="date" id="data" name="data" value="<?php echo $data; ?>" required>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-submit">Cadastrar</button>
                <a href="index.html" class="btn-cancel">Cancelar</a>
            </div>
        </form>
        
        <div class="info-box">
            <p><strong>Nota:</strong> Se o visitante não aparece na lista, cadastre-o primeiro em 
            <a href="cadastro_visitante.php">Cadastro de Visitante</a>.</p>
        </div>
    </div>
</body>
<footer>
    <p>&copy; Kauan Kaled</p>
</footer>
</html>
