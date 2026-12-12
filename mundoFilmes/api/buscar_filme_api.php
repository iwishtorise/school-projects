<?php
header('Content-Type: application/json');

$TMDB_API_KEY = getenv('TMDB_API_KEY') ?: ''; // definir no servidor, nunca commitar a chave

if (!isset($_GET['q']) || empty($_GET['q'])) {
    echo json_encode(['error' => 'Termo de busca não fornecido']);
    exit;
}

$query = urlencode($_GET['q']);
include("../includes/LigaBD.php");
$url = "https://api.themoviedb.org/3/search/movie?api_key=$TMDB_API_KEY&query=$query&language=pt-PT&page=1";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code == 200 && $response) {
    $data = json_decode($response, true);
    
    $results = [];
    if (isset($data['results'])) {
        foreach ($data['results'] as $movie) {
            if (!empty($movie['poster_path'])) {
                $results[] = [
                    'id' => $movie['id'],
                    'title' => $movie['title'],
                    'original_title' => $movie['original_title'],
                    'year' => substr($movie['release_date'], 0, 4),
                    'rating' => $movie['vote_average'],
                    'overview' => $movie['overview'],
                    'poster' => 'https://image.tmdb.org/t/p/w200' . $movie['poster_path'],
                    'poster_full' => 'https://image.tmdb.org/t/p/w500' . $movie['poster_path']
                ];
            }
        }
    }
    
    echo json_encode(['results' => $results]);
} else {
    echo json_encode(['error' => 'Erro na API', 'http_code' => $http_code]);
}
?>
