<?php
include("../includes/verificar_admin.php");
include("../includes/LigaBD.php");
?>

<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <title>Apagar Filmes - Mundo Filmes</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>

<nav class="navegar">
    <a href="../Home.php" class="nav-logo">mundoFilmes</a>
    <div class="navP">
        <?php
        if (isset($_SESSION['admin']) && $_SESSION['admin'] == 1) {
            echo '<a href="../Home.php">Casa</a>';
            echo '<a href="../filmes.php">Filmes</a>';
            echo '<a href="../genero.php">Género</a>';
            echo '<a href="inserir_filme_novo.php" style="color: var(--accent);">Inserir Filmes</a>';
            echo '<a href="apagar.php" style="color: var(--accent);">Apagar</a>';
            echo '<a href="consultar_BD.php" style="color: var(--accent);">Ver</a>';
        }
        ?>
    </div>
    <div class="nav-direita">
        <?php
        if (isset($_SESSION['admin']) && $_SESSION['admin'] == 1) {
            echo '<img src="../assets/logged.png" class="avatar" title="Administrador" style="border-color: var(--accent); box-shadow: 0 0 10px rgba(232,185,50,0.5);">';
            echo '<span style="color: var(--accent); margin-right: 10px;">👑 Admin</span>';
        }
        echo '<a href="../logout.php" class="btn-login">Logout</a>';
        ?>
    </div>
</nav>

<div class="filmes-section">
    <h2 class="section-title">Apagar Filmes</h2>
    
    <?php
    $sql = "SELECT * FROM filmes ORDER BY titulo"; 
    $resultado = mysqli_query($conexao, $sql);
    
    if ($resultado && mysqli_num_rows($resultado) > 0) 
    {
        echo "<div class='filmes-grid'>";
        
        while($linha = mysqli_fetch_assoc($resultado)) 
        {
            echo "<div class='filme-card' style='position: relative;'>";
            echo "<div class='filme-poster'>";
            $img_path = '../Imagens/' . htmlspecialchars($linha['imagem']);
            if (!empty($linha['imagem']) && file_exists($img_path)) {
                echo "<img src='$img_path' alt='" . htmlspecialchars($linha['titulo']) . "'>";
            } else {
                echo "<div style='background: var(--surface); height: 200px; display: flex; align-items: center; justify-content: center; color: var(--muted); font-size: 3rem; border-bottom: 1px solid var(--border);'>🖼️</div>";
            }
            
            // Botão de apagar sobre o poster (Versão Vermelha Fixa)
            echo "<div class='filme-hover' style='background: rgba(255,0,0,0.85); opacity: 1;'>";
            echo "<a href='apagar_Gravar.php?id=" . $linha['id_filme'] . "' class='btn-play-sm' style='background: #ff4444; color: white; text-decoration: none; font-weight: bold;'>ELIMINAR</a>";
            echo "</div>";
            
            echo "</div>";
            
            echo "<div class='filme-info'>";
            echo "<h3>" . htmlspecialchars($linha['titulo']) . "</h3>";
            echo "<div class='filme-meta'>";
            echo "<span>" . htmlspecialchars($linha['ano']) . "</span>";
            echo "<span class='classificacao'>" . htmlspecialchars($linha['classificacao']) . "</span>";
            echo "</div>";
            echo "<p>" . htmlspecialchars(substr($linha['descricao'], 0, 100)) . "...</p>";
            echo "</div>";
            echo "</div>";
        }
        
        echo "</div>";
    } 
    else 
    {
        echo "<p class='sem-filmes'>Nenhum filme encontrado para apagar.</p>";
    }
    
    mysqli_close($conexao);
    ?>
</div>

<div style="text-align: center; padding: 40px;">
    <a href="../Home.php" class="btn-info" style="text-decoration: none;">Voltar para Home</a>
</div>

</body>
</html>