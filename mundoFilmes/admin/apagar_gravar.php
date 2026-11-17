<?php
	include("../includes/LigaBD.php");
	
	$v1 = $_GET['id'];
	
	$sql = "DELETE FROM filmes WHERE id_filme = $v1";
?>

<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <title>Resultado da Operação - Mundo Filmes</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            background-color: #0a0a0f;
        }
        .message-container {
            background: #13131a;
            padding: 50px;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.08);
            text-align: center;
            max-width: 450px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.6);
            animation: fadeIn 0.5s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }
        .success { color: #44ff44; }
        .error { color: #ff4444; }
        
        h2 {
            font-family: 'Bebas Neue', sans-serif;
            letter-spacing: 2px;
            margin-bottom: 15px;
            font-size: 2rem;
        }
        
        p {
            color: #888;
            margin-bottom: 30px;
            font-size: 0.95rem;
        }
        
        .actions {
            display: flex;
            gap: 15px;
            justify-content: center;
        }
        
        .btn {
            padding: 12px 24px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #e8b932;
            color: #000;
        }
        
        .btn-primary:hover {
            opacity: 0.85;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: rgba(255,255,255,0.05);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        .btn-secondary:hover {
            background: rgba(255,255,255,0.1);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="message-container">
    <?php
    if (mysqli_query($conexao, $sql)) {
        echo '<div class="icon success">✅</div>';
        echo '<h2>Filme Apagado!</h2>';
        echo '<p>O registo foi removido com sucesso da base de dados.</p>';
    } else {
        echo '<div class="icon error">❌</div>';
        echo '<h2>Erro ao Apagar</h2>';
        echo '<p>' . mysqli_error($conexao) . '</p>';
    }
    mysqli_close($conexao);
    ?>
    
    <div class="actions">
        <a href="apagar.php" class="btn btn-primary">Voltar à Lista</a>
        <a href="../Home.php" class="btn btn-secondary">Ir para Home</a>
    </div>
</div>

</body>
</html>