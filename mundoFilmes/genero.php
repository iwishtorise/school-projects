<?php
session_start();
include("includes/LigaBD.php");

// Obter o ID do gênero da URL, se não especificado, mostrar todos
$genero_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Obter informações do gênero se especificado
$genero_info = null;
if ($genero_id > 0) {
    $sql_genero = "SELECT * FROM generos WHERE id_genero = $genero_id";
    $result_genero = mysqli_query($conexao, $sql_genero);
    if ($result_genero && mysqli_num_rows($result_genero) > 0) {
        $genero_info = mysqli_fetch_assoc($result_genero);
    }
}

// Construir query SQL base
$sql = "SELECT * FROM filmes";
if ($genero_id > 0 && $genero_info) {
    $sql .= " WHERE id_genero = $genero_id";
}
$sql .= " ORDER BY titulo";

$resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <title><?php echo $genero_info ? htmlspecialchars($genero_info['nome_genero']) : 'Todos os Gêneros'; ?> - Mundo Filmes</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>

<!-- NAV -->
<nav class="navegar">
    <a href="Home.php" class="nav-logo">mundoFilmes</a>
    <div class="navP">
        <a href="Home.php">Casa</a>
        <a href="genero.php">Género</a>
        <a href="filmes.php">Filmes</a>
        <?php
        if (isset($_SESSION['admin']) && $_SESSION['admin'] == 1) {
            echo '<a href="admin/inserir_filme_novo.php" style="color: var(--accent);">Inserir Filmes</a>';
            echo '<a href="admin/apagar.php" style="color: var(--accent);">Apagar</a>';
            echo '<a href="admin/consultar_BD.php" style="color: var(--accent);">Ver Filmes</a>';
        }
        ?>
    </div>
    <div class="nav-direita">
        <?php
        if (!isset($_SESSION['email'])) {
            echo '<a href="login.html" class="btn-login">Entrar</a>';
        } else {
            if (isset($_SESSION['admin']) && $_SESSION['admin'] == 1) {
                echo '<img src="assets/logged.png" class="avatar" title="Administrador" style="border-color: var(--accent); box-shadow: 0 0 10px rgba(232,185,50,0.5);">';
                echo '<span style="color: var(--accent); margin-right: 10px;">👑 Admin</span>';
            } else {
                echo '<img src="assets/logged.png" class="avatar" title="Conta">';
            }
            echo '<a href="logout.php" class="btn-login">Logout</a>';
        }
        ?>
        <form method="post" class="search-form">
            <input type="text" name="pesquisa" placeholder="Pesquisar…">
            <button type="submit" name="normal">&#9906;</button>
        </form>
    </div>
</nav>

<!-- GÊNEROS -->
<section class="filmes-section">
    <?php if ($genero_info): ?>
        <h2 class="section-title"><?php echo htmlspecialchars($genero_info['nome_genero']); ?></h2>
        <div style="margin-bottom: 30px;">
            <a href="genero.php" class="btn-info" style="text-decoration: none; font-size: 0.8rem;">← Todos os Gêneros</a>
        </div>
    <?php else: ?>
        <h2 class="section-title">Géneros</h2>
        
        <!-- Lista de Gêneros -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px;">
            <?php
            $sql_generos = "SELECT * FROM generos ORDER BY nome_genero";
            $result_generos = mysqli_query($conexao, $sql_generos);
            
            if ($result_generos && mysqli_num_rows($result_generos) > 0) {
                while ($genero = mysqli_fetch_assoc($result_generos)) {
                    // Contar filmes deste gênero
                    $sql_count = "SELECT COUNT(*) as total FROM filmes WHERE id_genero = " . $genero['id_genero'];
                    $result_count = mysqli_query($conexao, $sql_count);
                    $count = mysqli_fetch_assoc($result_count)['total'];
                    
                    echo "<div class='filme-card' style='text-align: center; cursor: pointer;' onclick='window.location.href=\"genero.php?id=" . $genero['id_genero'] . "\"'>";
                    echo "<div style='padding: 40px 20px; background: linear-gradient(135deg, var(--accent), #c4941a);'>";
                    echo "<h3 style='color: #000; margin: 0; font-size: 1.5rem;'>" . htmlspecialchars($genero['nome_genero']) . "</h3>";
                    echo "</div>";
                    echo "<div class='filme-info'>";
                    echo "<p style='color: var(--muted);'>$count filme" . ($count != 1 ? 's' : '') . "</p>";
                    echo "</div>";
                    echo "</div>";
                }
            }
            ?>
        </div>
        
        <h3 class="section-title" style="margin-top: 40px;">Todos os Filmes</h3>
    <?php endif; ?>

    <!-- FILMES -->
    <?php
    if ($resultado && mysqli_num_rows($resultado) > 0):
    ?>
        <div class="filmes-grid">
            <?php while ($linha = mysqli_fetch_assoc($resultado)): ?>
                <div class="filme-card">
                    <div class="filme-poster">
                        <img src="Imagens/<?= htmlspecialchars($linha['imagem']) ?>" alt="<?= htmlspecialchars($linha['titulo']) ?>">
                        <div class="filme-hover">
                            <a href="filme.php?id=<?= (int)$linha['id_filme'] ?>" class="btn-play-sm">&#9654; Ver</a>
                        </div>
                    </div>
                    <div class="filme-info">
                        <span class="hero-badge" style="font-size:0.65rem; margin-bottom:6px; display:inline-block;"><?= htmlspecialchars($linha['nome_genero'] ?? 'Sem Género') ?></span>
                        <h3><?= htmlspecialchars($linha['titulo']) ?></h3>
                        <div class="filme-meta">
                            <span><?= htmlspecialchars($linha['ano']) ?></span>
                            <span class="classificacao"><?= htmlspecialchars($linha['classificacao']) ?></span>
                        </div>
                        <p><?= htmlspecialchars($linha['descricao']) ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="sem-filmes">
            <?php 
            if ($genero_info) {
                echo "Nenhum filme encontrado em " . htmlspecialchars($genero_info['nome_genero']) . ".";
            } else {
                echo "Nenhum filme encontrado.";
            }
            ?>
        </p>
    <?php endif; ?>
</section>

<footer class="footer">
    <p>© <?= date('Y') ?> mundoFilmes — Todos os direitos reservados</p>
</footer>

</body>
</html>
