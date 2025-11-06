<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem de Visitas</title>
    <link rel="stylesheet" href="static/css.css">
</head>
<body>
    <div class="container">
        <h1>Listagem de Visitas</h1>
        
        <?php
        require_once 'db/db_connect.php';
        
        try {
            $sql = "SELECT 
                        dv.id,
                        dv.data,
                        v.cpf,
                        v.nome,
                        v.email
                    FROM datavisita dv
                    INNER JOIN visitante v ON dv.visitantes = v.cpf
                    ORDER BY dv.data DESC, v.nome ASC";
            
            $stmt = $pdo->query($sql);
            $visitas = $stmt->fetchAll();
            
            if (count($visitas) > 0): ?>
                <div class="table-container">
                    <table class="table-visitas">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Data da Visita</th>
                                <th>CPF</th>
                                <th>Nome do Visitante</th>
                                <th>E-mail</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($visitas as $visita): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($visita['id']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($visita['data'])); ?></td>
                                    <td><?php echo htmlspecialchars($visita['cpf']); ?></td>
                                    <td><?php echo htmlspecialchars($visita['nome']); ?></td>
                                    <td><?php echo htmlspecialchars($visita['email']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="info-box">
                    <p><strong>Total de visitas registradas:</strong> <?php echo count($visitas); ?></p>
                </div>
            <?php else: ?>
                <div class="info-box">
                    <p>Nenhuma visita registrada ainda.</p>
                </div>
            <?php endif;
            
        } catch (PDOException $e) {
            echo '<div class="error-message">Erro ao carregar visitas: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
        ?>
        
        <div class="form-actions">
            <a href="cadastro_visita.php" class="btn-submit">Cadastrar Nova Visita</a>
            <a href="index.html" class="btn-cancel">Voltar ao Menu</a>
        </div>
    </div>
</body>
<footer>
    <p>&copy; Kauan Kaled</p>
</footer>
</html>