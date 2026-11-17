<?php
include("../includes/LigaBD.php");

// Proteção simples: só funciona em localhost
function is_localhost(): bool {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    return $ip === '127.0.0.1' || $ip === '::1';
}

if (!is_localhost()) {
    die("Acesso negado. Este script so funciona em ambiente de desenvolvimento local.");
}

$admin_email_default = 'admin@admin.com';
$admin_pass_default = 'admin123';

$email = isset($_POST['email']) ? trim($_POST['email']) : $admin_email_default;
$password = isset($_POST['password']) ? trim($_POST['password']) : $admin_pass_default;

$mensagem = null;
$tipo = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_esc = mysqli_real_escape_string($conexao, $email);
    $pass_esc = mysqli_real_escape_string($conexao, $password);

    $sql_check = "SELECT * FROM utilizadores WHERE email = '$email_esc' LIMIT 1";
    $res = mysqli_query($conexao, $sql_check);

    if ($res && mysqli_num_rows($res) > 0) {
        $sql_upd = "UPDATE utilizadores SET password = '$pass_esc', admin = 1 WHERE email = '$email_esc'";
        if (mysqli_query($conexao, $sql_upd)) {
            $mensagem = "Conta atualizada e definida como admin.";
            $tipo = 'success';
        } else {
            $mensagem = "Erro ao atualizar: " . mysqli_error($conexao);
            $tipo = 'error';
        }
    } else {
        $sql_ins = "INSERT INTO utilizadores (email, password, admin) VALUES ('$email_esc', '$pass_esc', 1)";
        if (mysqli_query($conexao, $sql_ins)) {
            $mensagem = "Conta admin criada com sucesso.";
            $tipo = 'success';
        } else {
            $mensagem = "Erro ao inserir: " . mysqli_error($conexao);
            $tipo = 'error';
        }
    }
}

mysqli_close($conexao);
?>

<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <title>Configurar Admin - Mundo Filmes</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>

<div class="login-container">
    <div class="login-box" style="width: 520px;">
        <h2>CONFIGURAR ADMIN</h2>

        <?php if ($mensagem): ?>
            <p style="margin: 10px 0; color: <?php echo $tipo === 'success' ? '#44ff44' : ($tipo === 'error' ? '#ff4444' : '#e8b932'); ?>;">
                <?php echo htmlspecialchars($mensagem); ?>
            </p>
        <?php endif; ?>

        <p style="color: rgba(255,255,255,0.55); font-size: 0.9rem; margin-bottom: 20px;">
            Este ficheiro facilita a criacao da conta admin em ambiente local.
        </p>

        <form method="post">
            <input type="email" name="email" placeholder="Email do admin" value="<?php echo htmlspecialchars($email); ?>" required>
            <input type="text" name="password" placeholder="Password do admin" value="<?php echo htmlspecialchars($password); ?>" required>
            <button type="submit" class="confirmarRegistro">Criar/Promover Admin</button>
        </form>

        <div style="margin-top: 25px;">
            <a href="../login.html" class="btn-info" style="text-decoration:none;">Ir para Login</a>
        </div>
    </div>
</div>

</body>
</html>
