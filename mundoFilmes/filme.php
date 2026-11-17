<?php
session_start();
include("includes/LigaBD.php");
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: Home.php");
    exit;
}
$id  = (int) $_GET['id'];
$sql = "SELECT * FROM filmes WHERE id_filme = $id LIMIT 1";
$res = mysqli_query($conexao, $sql);
if (!$res || mysqli_num_rows($res) === 0) {
    header("Location: Home.php");
    exit;
}
$f = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <title><?= htmlspecialchars($f['titulo']) ?> - Mundo Filmes</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>

<!-- NAV -->
<nav class="navegar">
    <a href="Home.php" class="nav-logo">mundoFilmes</a>
    <div class="navP">
        <a href="Home.php">Casa</a>
        <a href="filmes.php">Filmes</a>
        <a href="genero.php">Género</a>
    </div>
    <div class="nav-direita">
        <?php
        if (!isset($_SESSION['email'])) {
            echo '<a href="login.html" class="btn-login">Entrar</a>';
        } else {
            echo '<img src="assets/logged.png" class="avatar" title="Conta">';
            echo '<a href="logout.php" class="btn-login">Logout</a>';
        }
        ?>
    </div>
</nav>

<!-- HERO COM IMAGEM DE FUNDO DESFOCADA -->
<div class="filme-hero" style="background-image: url('Imagens/<?= htmlspecialchars($f['imagem']) ?>');">
    <div class="filme-hero-overlay"></div>

    <!-- POSTER + INFO POR CIMA DO HERO -->
    <div class="filme-detalhe-wrap">
        <div class="filme-detalhe-poster">
            <img src="Imagens/<?= htmlspecialchars($f['imagem']) ?>" alt="<?= htmlspecialchars($f['titulo']) ?>">
        </div>
        <div class="filme-detalhe-info">
            <p class="hero-badge"><?= htmlspecialchars($f['nome_genero']) ?></p>
            <h1 class="detalhe-titulo"><?= htmlspecialchars($f['titulo']) ?></h1>
            <div class="detalhe-meta">
                <span>📅 <?= htmlspecialchars($f['ano']) ?></span>
                <span class="classificacao">⭐ <?= htmlspecialchars($f['classificacao']) ?></span>
            </div>
            <p class="detalhe-desc"><?= htmlspecialchars($f['descricao']) ?></p>
            <a href="Home.php" class="btn-info" style="display:inline-block; margin-top:28px;">&#8592; Voltar</a>
        </div>
    </div>
</div>

<!-- PLAYER -->
<?php if (!empty($f['video'])): ?>
<div class="filme-player-section">
    <h2 class="section-title">&#9654; Assistir</h2>
    <div class="filme-player">
        <iframe
            id="video-frame"
            src="<?= htmlspecialchars($f['video']) ?>"
            width="100%"
            height="100%"
            frameborder="0"
            allowfullscreen
            loading="lazy">
        </iframe>
    </div>
</div>
<?php endif; ?>

<footer class="footer">
    <p>© <?= date('Y') ?> mundoFilmes — Todos os direitos reservados</p>
</footer>

</body>
</html>