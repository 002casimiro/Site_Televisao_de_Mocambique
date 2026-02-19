<?php
// Nome do arquivo TS vindo da playlist
if (!isset($_GET['file'])) {
    http_response_code(400);
    echo "Arquivo não especificado";
    exit;
}

$file = $_GET['file'];

// URL completa do arquivo TS no Kiloview
$kiloviewUrl = 'http://196.28.226.68/hls/' . $file;

// Buscar o arquivo
$ch = curl_init($kiloviewUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
$data = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($data === false || $http_code != 200) {
    http_response_code(500);
    echo "Erro ao buscar o segmento";
    exit;
}

// Envia o arquivo TS com o tipo correto
header("Content-Type: video/MP2T");
echo $data;
