<?php
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');

$host = getenv('DB_HOST') ?: 'mysql';
$dbname = getenv('DB_NAME') ?: 'teste_db';
$username = getenv('DB_USER') ?: 'user_teste';
$password = getenv('DB_PASS') ?: 'userpass';

$usuarios = [];
$erro = '';

if (isset($_POST['buscar'])) {
    try {
        $conn = new mysqli($host, $username, $password, $dbname);
        
        if ($conn->connect_error) {
            throw new Exception("Erro de conexão");
        }
        
        $conn->set_charset("utf8mb4");
        
        // Buscar usuários
        $result = $conn->query("SELECT nome, email, cargo FROM usuarios ORDER BY nome");
        
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $usuarios[] = $row;
            }
        }
        
        $conn->close();
        
    } catch (Exception $e) {
        $erro = "Erro ao buscar dados: " . htmlspecialchars($e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Exercício DevOps</title>
</head>
<body>
    <h1>Olá, mundo!</h1>
    
    <form method="POST">
        <button type="submit" name="buscar">Buscar Usuários do Banco</button>
    </form>
    
    <br>
    
    <?php if ($erro): ?>
        <p><strong>Erro:</strong> <?= $erro ?></p>
    <?php endif; ?>
    
    <?php if (!empty($usuarios)): ?>
        <p><strong><?= count($usuarios) ?> usuários encontrados:</strong></p>
        <ul>
            <?php foreach ($usuarios as $user): ?>
                <li>
                    <strong><?= htmlspecialchars($user['nome']) ?></strong> - 
                    <?= htmlspecialchars($user['email']) ?> - 
                    <?= htmlspecialchars($user['cargo']) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    
</body>
</html>
