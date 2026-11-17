<?php
   session_start();
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <title>Home - Mundo Filmes</title>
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
            echo '<a href="admin/inserir_filme_novo.php" style="color: var(--accent);">Inserir</a>';
            echo '<a href="admin/apagar.php" style="color: var(--accent);">Apagar</a>';
            echo '<a href="admin/consultar_BD.php" style="color: var(--accent);">Ver</a>';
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
                echo '<span style="color: var(--accent); margin-right: 10px;">Admin</span>';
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

<!-- HERO SECTION -->
<section class="hero" style="background-image: url('Imagens/endgame_bg.jpg');">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <p class="hero-badge">EM DESTAQUE</p>
        <h1 class="hero-title">Vingadores:<br>Endgame</h1>
        <p class="hero-desc">Uma saga épica sobre sacrifício, esperança e o poder da união. Os Vingadores fazem uma última tentativa para reverter os estragos causados por Thanos.</p>
        <div class="hero-actions">
            <a href="filme.php?id=1" class="btn-play">&#9654; Assistir</a>
            <a href="filme.php?id=1" class="btn-info">+ Detalhes</a>
        </div>
    </div>
    <div class="hero-video-wrapper">
        <div class="video-thumb">
            <img src="Imagens/Os_Vingadores_2012.jpg" alt="Trailer">
            <div class="play-btn"><a href = "https://youtu.be/TcMBFSGVi1c?si=aIwtS6XYsnhsC2Pm" style = "text-decoration:none; color: white">&#9654;</a></div>
            <span class="video-label">Trailer Oficial</span>
        </div>
    </div>
</section>

<!-- FILMES -->
<section class="filmes-section">
    <h2 class="section-title">Catálogo</h2>

    <?php
    include("includes/LigaBD.php");

    if (!empty($_POST["pesquisa"])) {
        $v1  = mysqli_real_escape_string($conexao, $_POST["pesquisa"]);
        $sql = "SELECT * FROM filmes WHERE titulo LIKE '%$v1%' OR descricao LIKE '%$v1%'";
    } else {
        $sql = "SELECT * FROM filmes";
    }

    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0):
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
    <p class="sem-filmes">Nenhum filme encontrado.</p>
    <?php endif; ?>
</section>

<footer class="footer">
    <p>© <?= date('Y') ?> mundoFilmes — Todos os direitos reservados @fabioznn dev</p>
</footer>

</body>
</html>