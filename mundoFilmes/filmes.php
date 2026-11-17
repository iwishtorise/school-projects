<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <title>Filmes - Mundo Filmes</title>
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
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero" style="background-image: url('Imagens/endgame_bg.jpg');">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <p class="hero-badge">CATÁLOGO COMPLETO</p>
        <h1 class="hero-title">Todos os<br>Filmes</h1>
        <p class="hero-desc">Explore nossa coleção completa de filmes organizados por gênero. Encontre seus favoritos e descubra novos títulos.</p>
        <div class="hero-actions">
            <a href="genero.php" class="btn-play">🎭 Explorar Gêneros</a>
            <a href="Home.php" class="btn-info">← Voltar</a>
        </div>
    </div>
</section>

<!-- FILMES SECTION -->
<section class="filmes-section">
    <h2 class="section-title">Navegar por Gênero</h2>
    
    <div style="text-align: center; margin-bottom: 40px;">
        <p style="color: var(--muted); font-size: 1.1rem; max-width: 600px; margin: 0 auto;">
            Escolha um gênero abaixo para ver todos os filmes disponíveis em cada categoria.
        </p>
    </div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-bottom: 60px;">
        <a href="genero.php?id=1" class="filme-card" style="text-decoration: none; color: inherit;">
            <div class="filme-poster" style="background: linear-gradient(135deg, #ff6b6b, #c92a2a); display: flex; align-items: center; justify-content: center; height: 200px;">
                <h3 style="color: white; margin: 0; font-size: 2rem;">🎬</h3>
            </div>
            <div class="filme-info" style="text-align: center;">
                <h3>Ação</h3>
                <p style="color: var(--muted);">Filmes emocionantes e cheios de adrenalina</p>
            </div>
        </a>
        
        <a href="genero.php?id=2" class="filme-card" style="text-decoration: none; color: inherit;">
            <div class="filme-poster" style="background: linear-gradient(135deg, #ffd43b, #fab005); display: flex; align-items: center; justify-content: center; height: 200px;">
                <h3 style="color: #000; margin: 0; font-size: 2rem;">😂</h3>
            </div>
            <div class="filme-info" style="text-align: center;">
                <h3>Comédia</h3>
                <p style="color: var(--muted);">Filmes para rir e se divertir</p>
            </div>
        </a>
        
        <a href="genero.php?id=3" class="filme-card" style="text-decoration: none; color: inherit;">
            <div class="filme-poster" style="background: linear-gradient(135deg, #4dabf7, #339af0); display: flex; align-items: center; justify-content: center; height: 200px;">
                <h3 style="color: white; margin: 0; font-size: 2rem;">🎭</h3>
            </div>
            <div class="filme-info" style="text-align: center;">
                <h3>Drama</h3>
                <p style="color: var(--muted);">Histórias emocionantes e profundas</p>
            </div>
        </a>
        
        <a href="genero.php?id=4" class="filme-card" style="text-decoration: none; color: inherit;">
            <div class="filme-poster" style="background: linear-gradient(135deg, #495057, #212529); display: flex; align-items: center; justify-content: center; height: 200px;">
                <h3 style="color: white; margin: 0; font-size: 2rem;">😱</h3>
            </div>
            <div class="filme-info" style="text-align: center;">
                <h3>Terror</h3>
                <p style="color: var(--muted);">Filmes de arrepiar e suspense</p>
            </div>
        </a>
        
        <a href="genero.php?id=5" class="filme-card" style="text-decoration: none; color: inherit;">
            <div class="filme-poster" style="background: linear-gradient(135deg, #9775fa, #7950f2); display: flex; align-items: center; justify-content: center; height: 200px;">
                <h3 style="color: white; margin: 0; font-size: 2rem;">🚀</h3>
            </div>
            <div class="filme-info" style="text-align: center;">
                <h3>Ficção Científica</h3>
                <p style="color: var(--muted);">Aventuras espaciais e futuristas</p>
            </div>
        </a>
    </div>
    
    <div style="text-align: center;">
        <a href="genero.php" class="btn-play" style="text-decoration: none;">Ver Todos os Gêneros</a>
    </div>
</section>

<footer class="footer">
    <p>© <?= date('Y') ?> mundoFilmes — Todos os direitos reservados</p>
</footer>

</body>
</html>
