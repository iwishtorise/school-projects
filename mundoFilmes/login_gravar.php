<?php
   session_start();
?>

<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <title>Login - Mundo Filmes</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="login-container">

    <div class="login-box">

        <h2>MUNDO FILMES</h2>

        <?php
        $v1 = $_POST["email"];
        $v2 = $_POST["password"];  

        $servidor = 'localhost';
        $username = 'root';
        $password = '';
        $nome_BD = 'mundofilmes';

        $conexao = mysqli_connect($servidor, $username, $password, $nome_BD);

        if (!$conexao) 
            die("Conexão à BD falhou: " . mysqli_connect_error());

        $sql = "SELECT * FROM utilizadores where email='$v1' and password='$v2'";
        $resultado = mysqli_query($conexao, $sql);

        if (mysqli_num_rows($resultado) > 0)
        {
            $usuario = mysqli_fetch_assoc($resultado);
            $_SESSION["email"] = $v1;
            $_SESSION["password"] = $v2;
            $_SESSION["admin"] = $usuario["admin"]; // 0 ou 1

            if (empty($_SESSION['email']))
            {
                header('Location: login_erro.php');
            }
            else
            {
                header('Location: Home.php');
            }
        }
        else
        {
            echo "<p class='login-error'>Utilizador ou palavra-passe estão errados.</p>";
            echo "<a href='login.html'>Voltar ao login</a>";
        }
        ?>

    </div>

</div>

</body>
</html>