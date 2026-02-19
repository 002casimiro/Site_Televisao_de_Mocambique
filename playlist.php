<?php
// URL do stream HTTP do Kiloview
$kiloviewUrl = 'http://196.28.226.68/hls/tvm/playlist.m3u8';

// Buscar a playlist original
$playlist = file_get_contents($kiloviewUrl);
if ($playlist === false) {
    http_response_code(500);
    echo "Erro ao buscar a playlist";
    exit;
}

// Corrige os caminhos dos segmentos .ts para apontar para o proxy PHP
$playlist = preg_replace_callback('/(.*\.ts)/', function($matches) {
    return 'ts.php?file=' . urlencode($matches[1]);
}, $playlist);

// Define o tipo MIME correto e envia a playlist
header("Content-Type: application/vnd.apple.mpegurl");
echo $playlist;
