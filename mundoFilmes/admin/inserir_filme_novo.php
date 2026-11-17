<?php
include("../includes/verificar_admin.php");
include("../includes/LigaBD.php");
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <title>Inserir Filme - Mundo Filmes</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="../assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        .container-admin {
            max-width: 900px;
            margin: 0 auto;
            padding: 70px 20px 40px;
        }
        
        /* Layout em Duas Colunas Principal */
        .admin-main-grid {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 20px;
            align-items: start;
        }

        .page-header {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border);
        }
        .page-header h1 {
            font-family: var(--font-display);
            font-size: 2rem;
            color: var(--accent);
            letter-spacing: 2px;
            margin: 0;
        }
        
        .admin-section {
            background: var(--surface);
            padding: 18px;
            border-radius: 12px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }
        
        .admin-section h2 {
            font-family: var(--font-display);
            font-size: 1.3rem;
            color: #fff;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            opacity: 0.9;
        }

        /* Busca Ultra Compacta */
        .search-input-group {
            display: flex;
            background: var(--bg);
            padding: 4px;
            border-radius: 8px;
            border: 1px solid var(--border);
        }
        .search-input-group input {
            flex: 1;
            padding: 10px 12px;
            border: none;
            background: transparent;
            color: #fff;
            font-size: 0.9rem;
            outline: none;
        }
        .btn-search {
            padding: 8px 16px;
            background: var(--accent);
            color: #000;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
        }
        
        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
            gap: 10px;
            margin-top: 15px;
            max-height: 480px;
            overflow-y: auto;
            padding-right: 5px;
        }
        /* Scrollbar fina */
        .results-grid::-webkit-scrollbar { width: 4px; }
        .results-grid::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }

        .result-card {
            background: var(--bg);
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            border: 1px solid var(--border);
            transition: all 0.2s;
        }
        .result-card:hover, .result-card.selected {
            border-color: var(--accent);
            background: rgba(232,185,50,0.05);
        }
        .result-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
        .result-info { padding: 6px; }
        .result-info h4 { 
            font-size: 0.75rem; 
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Formulário Consolidado */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 12px;
        }
        .form-group { display: flex; flex-direction: column; gap: 4px; }
        .form-group label { font-size: 0.7rem; color: var(--muted); text-transform: uppercase; }
        .form-control {
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--bg);
            color: #fff;
            font-size: 0.9rem;
            transition: border-color 0.2s;
        }
        .form-control:focus { outline: none; border-color: var(--accent); }
        
        .preview-mini-box {
            display: flex;
            gap: 12px;
            background: rgba(255,255,255,0.02);
            padding: 10px;
            border-radius: 8px;
            border: 1px dashed var(--border);
            margin-bottom: 15px;
        }
        .preview-image {
            width: 60px;
            height: 90px;
            border-radius: 4px;
            object-fit: cover;
            display: none;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: var(--accent);
            color: #000;
            border: none;
            border-radius: 8px;
            font-family: var(--font-display);
            font-size: 1.3rem;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-submit:hover { transform: scale(1.01); box-shadow: 0 0 20px rgba(232,185,50,0.2); }
        
        @media (max-width: 850px) {
            .admin-main-grid { grid-template-columns: 1fr; }
            .container-admin { padding-top: 80px; }
        }
    </style>
</head>
<body>

<nav class="navegar">
    <a href="Home.php" class="nav-logo">mundoFilmes</a>
    <div class="navP">
        <?php
        echo '<a href="../Home.php">Casa</a>';
        echo '<a href="../genero.php">Género</a>';
        echo '<a href="../filmes.php">Filmes</a>';
        echo '<a href="apagar.php" style="color: var(--accent);">Apagar</a>';
        echo '<a href="consultar_BD.php" style="color: var(--accent);">Ver</a>';
        ?>
    </div>
    <div class="nav-direita">
        <?php
        echo '<img src="../assets/logged.png" class="avatar" title="Administrador" style="border-color: var(--accent); box-shadow: 0 0 10px rgba(232,185,50,0.5);">';
        ?>
        <span style="color: var(--accent); margin-right: 10px;">👑 Admin</span>
        <?php
        echo '<a href="../logout.php" class="btn-login">Logout</a>';
        ?>
    </div>
</nav>

<div class="container-admin">
    
    <div class="page-header">
        <h1>Gestão de Catálogo</h1>
    </div>

    <div class="admin-main-grid">
        <!-- BUSCA (COLUNA ESQUERDA) -->
        <div class="admin-section">
            <h2>🔍 Busca TMDB</h2>
            <div class="search-input-group">
                <input type="text" id="searchInput" placeholder="Nome do filme..." onkeypress="if(event.key==='Enter')buscarFilme()">
                <button class="btn-search" id="btnSearch" onclick="buscarFilme()">Ir</button>
            </div>
            <div id="searchResults"></div>
        </div>

        <!-- FORMULÁRIO (COLUNA DIREITA) -->
        <div class="admin-section">
            <h2>📝 Dados do Filme</h2>
            
            <form action="gravar_filme_api.php" method="POST" enctype="multipart/form-data" id="filmeForm">
                <input type="hidden" name="tmdb_id" id="tmdb_id" value="">
                <input type="hidden" name="poster_url" id="poster_url" value="">
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Título</label>
                        <input type="text" name="titulo" id="titulo" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Ano</label>
                        <input type="number" name="ano" id="ano" class="form-control" required>
                    </div>
					<div class="form-group">
                        <label>ator Principal</label>
                        <input type="text" name="ator" id="ator" class="form-control" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Nota</label>
                        <input type="number" step="0.1" name="classificacao" id="classificacao" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Género</label>
                        <select name="id_genero" id="id_genero" class="form-control" required>
                            <option value=""></option>
                            <?php
                            $sql = "SELECT * FROM generos ORDER BY nome_genero";
                            $resultado = mysqli_query($conexao, $sql);
                            while ($linha = mysqli_fetch_assoc($resultado)) {
                                echo "<option value='".$linha['id_genero']."'>".$linha['nome_genero']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-group" style="margin-bottom: 12px;">
                    <label>Sinopse</label>
                    <textarea name="descricao" id="descricao" class="form-control" rows="3"></textarea>
                </div>
                
                <div class="form-group" style="margin-bottom: 12px;">
                    <label>Link Trailer (ID/URL)</label>
                    <input type="text" name="video" id="video" class="form-control">
                </div>
                
                <div class="preview-mini-box">
                    <img id="previewImage" class="preview-image" alt="P">
                    <div style="flex:1">
                        <label style="font-size:0.65rem; color:var(--muted); display:block; margin-bottom:5px;">IMAGEM / POSTER</label>
                        <input type="file" name="imagem" id="imagemFile" accept="image/*" style="font-size:0.7rem; color:#888;">
                        <p id="autoDownloadMsg" style="color: var(--accent); font-size: 0.7rem; display: none; margin-top:5px;">✨ TMDB Sync Ativo</p>
                    </div>
                </div>
                
                <button type="submit" class="btn-submit">GRAVAR FILME</button>
                
                <p style="text-align: center; margin-top: 10px;">
                    <a href="../Home.php" style="color: var(--muted); text-decoration: none; font-size: 0.8rem;">Cancelar</a>
                </p>
            </form>
        </div>
    </div>
</div>

<script>
function buscarFilme() {
    const query = document.getElementById('searchInput').value.trim();
    if (!query) return;
    
    const btn = document.getElementById('btnSearch');
    const resultsDiv = document.getElementById('searchResults');
    
    btn.disabled = true;
    btn.textContent = 'Buscando...';
    resultsDiv.innerHTML = '<div class="loading">Buscando na TMDB</div>';
    
    fetch('../api/buscar_filme_api.php?q=' + encodeURIComponent(query))
        .then(response => response.json())
        .then(data => {
            btn.disabled = false;
            btn.textContent = 'Buscar';
            
            if (data.error) {
                resultsDiv.innerHTML = '<p style="color: red;">Erro: ' + data.error + '</p>';
                return;
            }
            
            if (!data.results || data.results.length === 0) {
                resultsDiv.innerHTML = '<p style="color: var(--muted);">Nenhum filme encontrado. Tente outro termo.</p>';
                return;
            }
            
            let html = '<p style="color: var(--muted); margin-bottom: 10px;">Clique em um filme para preencher o formulário:</p>';
            html += '<div class="results-grid">';
            
            data.results.forEach(movie => {
                html += `
                    <div class="result-card" onclick="selecionarFilme(${movie.id}, '${escapeJs(movie.title)}', '${movie.year}', ${movie.rating}, '${escapeJs(movie.overview)}', '${movie.poster_full}')">
                        <img src="${movie.poster}" alt="${movie.title}" loading="lazy">
                        <div class="result-info">
                            <h4>${movie.title}</h4>
                            <p>${movie.year} ⭐ ${movie.rating}</p>
                        </div>
                    </div>
                `;
            });
            
            html += '</div>';
            resultsDiv.innerHTML = html;
        })
        .catch(error => {
            btn.disabled = false;
            btn.textContent = 'Buscar';
            resultsDiv.innerHTML = '<p style="color: red;">Erro na conexão: ' + error.message + '</p>';
        });
}

function selecionarFilme(id, titulo, ano, rating, overview, posterUrl) {
    // Preencher formulário
    document.getElementById('tmdb_id').value = id;
    document.getElementById('titulo').value = titulo;
    document.getElementById('ano').value = ano;
    document.getElementById('classificacao').value = rating;
    document.getElementById('descricao').value = overview;
    document.getElementById('video').value = 'https://myembed.biz/filme/' + id;
    document.getElementById('poster_url').value = posterUrl;
    
    // Mostrar preview
    const preview = document.getElementById('previewImage');
    preview.src = posterUrl;
    preview.style.display = 'block';
    
    // Mensagem de download automático
    document.getElementById('autoDownloadMsg').style.display = 'inline';
    
    // Desabilitar upload de arquivo (vai baixar automaticamente)
    document.getElementById('imagemFile').disabled = true;
    
    // Destacar card selecionado
    document.querySelectorAll('.result-card').forEach(card => card.classList.remove('selected'));
    event.currentTarget.classList.add('selected');
    
    // Scroll para o formulário
    document.querySelector('.form-section').scrollIntoView({ behavior: 'smooth' });
}

function escapeJs(str) {
    if (!str) return '';
    return str.replace(/\\/g, '\\\\')
              .replace(/'/g, "\\'")
              .replace(/"/g, '\\"')
              .replace(/\n/g, '\\n')
              .replace(/\r/g, '\\r');
}

// Permitir upload manual se quiser
function habilitarUploadManual() {
    document.getElementById('imagemFile').disabled = false;
    document.getElementById('autoDownloadMsg').style.display = 'none';
    document.getElementById('poster_url').value = '';
}
</script>

</body>
</html>
