<?php
include("../includes/verificar_admin.php");
include("../includes/LigaBD.php");

$TMDB_API_KEY = getenv('TMDB_API_KEY') ?: ''; // definir no servidor, nunca commitar a chave

echo "<!DOCTYPE html>
<html lang='pt-PT'>
<head>
    <meta charset='UTF-8'>
    <title>Gravando Filme...</title>
    <link rel='stylesheet' href='../assets/style.css'>
    <style>
        body { background: #0a0a0f; color: #fff; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .feedback-container { background: #13131a; padding: 40px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.08); text-align: center; max-width: 500px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.6); animation: fadeIn 0.4s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        h2 { font-family: 'Bebas Neue', sans-serif; letter-spacing: 2px; margin-bottom: 20px; }
        .status-icon { font-size: 3rem; margin-bottom: 15px; display: block; }
        .btn-group { display: flex; gap: 12px; justify-content: center; margin-top: 30px; flex-wrap: wrap; }
        .btn-custom { padding: 12px 24px; border-radius: 4px; text-decoration: none; font-weight: 500; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; transition: all 0.2s; display: inline-block; }
        .btn-primary { background: var(--accent); color: #000; }
        .btn-secondary { background: rgba(255,255,255,0.05); color: #fff; border: 1px solid rgba(255,255,255,0.1); }
        .btn-custom:hover { transform: translateY(-2px); opacity: 0.9; }
    </style>
</head>
<body>
<div class='feedback-container'>";

// Receber dados do form
$titulo = mysqli_real_escape_string($conexao, $_POST['titulo']);
$ator = mysqli_real_escape_string($conexao, $_POST['ator']);
$ano = (int)$_POST['ano'];
$classificacao = (float)$_POST['classificacao'];
$id_genero = (int)$_POST['id_genero'];
$descricao = mysqli_real_escape_string($conexao, $_POST['descricao']);
$video = mysqli_real_escape_string($conexao, $_POST['video']);
$tmdb_id = isset($_POST['tmdb_id']) ? (int)$_POST['tmdb_id'] : 0;
$poster_url = isset($_POST['poster_url']) ? $_POST['poster_url'] : '';

// Verificar se o filme já existe (antes de qualquer download/upload)
$sql_check = "SELECT id_filme, imagem FROM filmes WHERE titulo = '$titulo' AND ano = $ano LIMIT 1";
$result_check = mysqli_query($conexao, $sql_check);

if ($result_check && mysqli_num_rows($result_check) > 0) {
    $existente = mysqli_fetch_assoc($result_check);
    $id_existente = (int)$existente['id_filme'];
    $imagem_existente = $existente['imagem'] ?? '';
    $img_path_existente = !empty($imagem_existente) ? ("../Imagens/" . $imagem_existente) : '';
    $tem_imagem = !empty($imagem_existente) && file_exists($img_path_existente);

    // Se já existe e já tem imagem, não faz download nem insere novamente
    if ($tem_imagem) {
        echo "<span class='status-icon'>⚠️</span>";
        echo "<h2 style='color: var(--accent);'>Filme já existe!</h2>";
        echo "<p style='color: #888;'>O filme <strong>$titulo</strong> ($ano) já está registado com imagem no sistema.</p>";
        echo "<div class='btn-group'>";
        echo "<a href='inserir_filme_novo.php' class='btn-custom btn-primary'>← Tentar Outro</a>";
        echo "<a href='../Home.php' class='btn-custom btn-secondary'>Voltar à Home</a>";
        echo "</div>";
        mysqli_close($conexao);
        echo "</div></body></html>";
        exit;
    }

    // Se já existe mas está sem imagem, tenta obter imagem (upload manual ou TMDB)
    echo "<span class='status-icon'>♻️</span>";
    echo "<h2 style='color: var(--accent);'>A recuperar imagem...</h2>";
    echo "<p style='color: #888;'>O filme <strong>$titulo</strong> existe mas está sem poster. A atualizar...</p>";

    // Criar nome do arquivo de imagem
    $nome_imagem = preg_replace('/[^a-zA-Z0-9]/', '_', $titulo) . '_' . $ano . '.jpg';
    $caminho_imagem = "../Imagens/" . $nome_imagem;
    $imagem_baixada = false;

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0 && $_FILES['imagem']['size'] > 0) {
        $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'jfif'])) {
            $nome_imagem = preg_replace('/[^a-zA-Z0-9]/', '_', $titulo) . '_' . $ano . '.' . $ext;
            $caminho_imagem = "../Imagens/" . $nome_imagem;

            if (move_uploaded_file($_FILES['imagem']['tmp_name'], $caminho_imagem)) {
                echo "<p style='color: green;'>✅ Imagem enviada manualmente</p>";
                $imagem_baixada = true;
            } else {
                echo "<p style='color: red;'>❌ Erro no upload manual</p>";
            }
        }
    } elseif ($tmdb_id > 0) {
        if (empty($poster_url)) {
            $movie_url = "https://api.themoviedb.org/3/movie/$tmdb_id?api_key=$TMDB_API_KEY&language=pt-PT";
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $movie_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $movie_data = curl_exec($ch);
            curl_close($ch);

            $movie_json = json_decode($movie_data, true);
            if (isset($movie_json['poster_path']) && !empty($movie_json['poster_path'])) {
                $poster_url = 'https://image.tmdb.org/t/p/w500' . $movie_json['poster_path'];
            }
        }

        if (!empty($poster_url)) {
            echo "<p>Baixando imagem do TMDB...</p>";
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $poster_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $img_data = curl_exec($ch);
            $img_http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($img_http == 200 && strlen($img_data) > 1000) {
                if (file_put_contents($caminho_imagem, $img_data)) {
                    echo "<p style='color: green;'>✅ Imagem baixada do TMDB</p>";
                    $imagem_baixada = true;
                } else {
                    echo "<p style='color: red;'>❌ Erro ao salvar imagem</p>";
                }
            } else {
                echo "<p style='color: red;'>❌ Erro ao baixar do TMDB (HTTP $img_http)</p>";
            }
        }
    }

    if ($imagem_baixada) {
        $sql_upd = "UPDATE filmes SET imagem = '" . mysqli_real_escape_string($conexao, $nome_imagem) . "' WHERE id_filme = $id_existente";
        if (mysqli_query($conexao, $sql_upd)) {
            echo "<p style='color: #44ff44; margin-top: 15px;'>✅ Poster atualizado com sucesso!</p>";
            echo "<img src='$caminho_imagem' style='max-height: 300px; border-radius: 8px; margin: 15px 0;' />";
        } else {
            echo "<p style='color: #ff4444;'>❌ Erro ao gravar imagem na BD.</p>";
        }
    } else {
        echo "<p style='color: #ffb700;'>⚠️ Não foi possível obter o poster.</p>";
    }

    mysqli_close($conexao);
    echo "<div class='btn-group'>";
    echo '<a href="inserir_filme_novo.php" class="btn-custom btn-primary">Inserir Outro</a>';
    echo '<a href="../Home.php" class="btn-custom btn-secondary">Voltar à Home</a>';
    echo "</div>";
    echo "</div></body></html>";
    exit;
}

// Debug info
if (empty($tmdb_id) && empty($poster_url) && (!isset($_FILES['imagem']) || $_FILES['imagem']['error'] !== 0)) {
    echo "<p style='color: orange;'>⚠️ <strong>Dica:</strong> Para baixar a imagem automaticamente, use a busca acima e clique em um filme da lista. Se preencher manualmente, faça upload da imagem.</p>";
}

// Obter nome do gênero
$sql_genero = "SELECT nome_genero FROM generos WHERE id_genero = $id_genero";
$result_genero = mysqli_query($conexao, $sql_genero);
$nome_genero = '';
if ($result_genero && mysqli_num_rows($result_genero) > 0) {
    $nome_genero = mysqli_fetch_assoc($result_genero)['nome_genero'];
}

// Criar nome do arquivo de imagem
$nome_imagem = preg_replace('/[^a-zA-Z0-9]/', '_', $titulo) . '_' . $ano . '.jpg';
$caminho_imagem = "../Imagens/" . $nome_imagem;

// Verificar se foi feito upload manual ou se deve baixar do TMDB
$imagem_baixada = false;

if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0 && $_FILES['imagem']['size'] > 0) {
    // Upload manual
    $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'jfif'])) {
        $nome_imagem = preg_replace('/[^a-zA-Z0-9]/', '_', $titulo) . '_' . $ano . '.' . $ext;
        $caminho_imagem = "../Imagens/" . $nome_imagem;
        
        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $caminho_imagem)) {
            echo "<p style='color: green;'>✅ Imagem enviada manualmente</p>";
            $imagem_baixada = true;
        } else {
            echo "<p style='color: red;'>❌ Erro no upload manual</p>";
        }
    }
} elseif ($tmdb_id > 0) {
    // Baixar do TMDB - usar poster_url ou buscar pelo ID
    if (empty($poster_url)) {
        // Buscar poster_path na API do TMDB
        $movie_url = "https://api.themoviedb.org/3/movie/$tmdb_id?api_key=$TMDB_API_KEY&language=pt-PT";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $movie_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $movie_data = curl_exec($ch);
        curl_close($ch);
        
        $movie_json = json_decode($movie_data, true);
        if (isset($movie_json['poster_path']) && !empty($movie_json['poster_path'])) {
            $poster_url = 'https://image.tmdb.org/t/p/w500' . $movie_json['poster_path'];
        }
    }
    
    if (!empty($poster_url)) {
        echo "<p>Baixando imagem do TMDB...</p>";
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $poster_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $img_data = curl_exec($ch);
        $img_http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($img_http == 200 && strlen($img_data) > 1000) {
            if (file_put_contents($caminho_imagem, $img_data)) {
                echo "<p style='color: green;'>✅ Imagem baixada do TMDB</p>";
                $imagem_baixada = true;
            } else {
                echo "<p style='color: red;'>❌ Erro ao salvar imagem</p>";
            }
        } else {
            echo "<p style='color: red;'>❌ Erro ao baixar do TMDB (HTTP $img_http)</p>";
        }
    } else {
        echo "<p style='color: orange;'>⚠️ Sem URL do poster disponível</p>";
    }
}

// Se não conseguiu imagem, criar um placeholder
if (!$imagem_baixada) {
    echo "<p style='color: orange;'>⚠️ Sem imagem - filme será inserido sem poster</p>";
    $nome_imagem = '';
}

// Inserir no banco
$sql = "INSERT INTO filmes (titulo, ano, classificacao, id_genero, nome_genero, descricao, video, imagem, ator_principal) VALUES (
    '$titulo',
    $ano,
    $classificacao,
    $id_genero,
    '" . mysqli_real_escape_string($conexao, $nome_genero) . "',
    '$descricao',
    '$video',
    '" . mysqli_real_escape_string($conexao, $nome_imagem) . "',
	'$ator'
)";

if (mysqli_query($conexao, $sql)) {
    $novo_id = mysqli_insert_id($conexao);
    echo "<span class='status-icon'>🎬</span>";
    echo "<h2 style='color: #44ff44;'>Filme Gravado!</h2>";
    echo "<p style='color: #888;'><strong>$titulo</strong> ($ano) foi adicionado à biblioteca.</p>";
    
    if ($imagem_baixada) {
        echo "<img src='$caminho_imagem' style='max-height: 300px; border-radius: 8px; margin: 15px 0;' />";
    }
} else {
    echo "<span class='status-icon'>❌</span>";
    echo "<h2 style='color: #ff4444;'>Erro na Gravação</h2>";
    echo "<p style='color: #888;'>" . mysqli_error($conexao) . "</p>";
}

mysqli_close($conexao);

echo "<div class='btn-group'>";
echo '<a href="inserir_filme_novo.php" class="btn-custom btn-primary">Inserir Outro</a>';
echo '<a href="../Home.php" class="btn-custom btn-secondary">Voltar à Home</a>';
echo "</div>";

echo "</div></body></html>";
?>
