<?php
// proxy.php - Proxy para stream HLS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/vnd.apple.mpegurl');

$stream_url = 'http://196.28.226.68/hls/tvm/playlist.m3u8';

// Se for uma requisição para segmentos .ts
if (isset($_GET['segment'])) {
    $segment_url = urldecode($_GET['segment']);
    header('Content-Type: video/MP2T');
    
    // Buscar e retornar o segmento
    $content = file_get_contents($segment_url);
    echo $content;
    exit;
}

// Buscar playlist principal
$playlist = file_get_contents($stream_url);

// Substituir URLs dos segmentos para usar o proxy
$playlist = preg_replace_callback('/(.+\.ts)/', function($matches) {
    $segment = $matches[1];
    // Se for URL relativa, converter para absoluta
    if (!filter_var($segment, FILTER_VALIDATE_URL)) {
        $segment = 'http://196.28.226.68/hls/tvm/' . $segment;
    }
    return 'proxy.php?segment=' . urlencode($segment);
}, $playlist);

echo $playlist;
?>