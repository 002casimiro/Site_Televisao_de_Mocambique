<?php
// api_programacao_final.php - Busca dados SEMPRE
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

// Não mostrar erros
ini_set('display_errors', 0);
error_reporting(0);

function sendResponse($success, $data = [], $message = '') {
    $response = [
        'success' => $success,
        'message' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    if ($success) {
        $response = array_merge($response, $data);
    }
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    // Incluir conexão
    include('includes/dbcoon.php');
    
    if (!isset($dbh)) {
        sendResponse(false, [], 'Erro de conexão');
    }
    
    // Data da requisição (hoje por padrão)
    $data_request = date('Y-m-d');
    if (isset($_GET['data']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['data'])) {
        $data_request = $_GET['data'];
    }
    
    // QUERY 1: Primeiro, buscar programação básica SEM filtro de ativo
    $sql1 = "SELECT 
                pd.id,
                pd.data_programacao as data,
                TIME_FORMAT(pd.horario, '%H:%i') as horario,
                pd.programa_id,
                pd.observacao_id
            FROM programacao_dia pd
            WHERE pd.data_programacao = ?
            ORDER BY pd.horario ASC";
    
    $stmt1 = $dbh->prepare($sql1);
    $stmt1->execute([$data_request]);
    $basic_results = $stmt1->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($basic_results)) {
        // Se não houver para hoje, buscar próxima data disponível
        $sql_next = "SELECT data_programacao FROM programacao_dia 
                    WHERE data_programacao >= ? 
                    ORDER BY data_programacao ASC 
                    LIMIT 1";
        $stmt_next = $dbh->prepare($sql_next);
        $stmt_next->execute([$data_request]);
        $next_date = $stmt_next->fetch(PDO::FETCH_COLUMN);
        
        if ($next_date) {
            // Buscar para a próxima data
            $stmt1->execute([$next_date]);
            $basic_results = $stmt1->fetchAll(PDO::FETCH_ASSOC);
            $data_request = $next_date;
        }
    }
    
    if (empty($basic_results)) {
        sendResponse(true, [
            'date' => $data_request,
            'programs' => [],
            'total' => 0,
            'message' => 'Nenhuma programação encontrada no sistema'
        ]);
    }
    
    // Processar cada programa
    $programs = [];
    
    foreach ($basic_results as $item) {
        // Buscar informações do programa (sem filtro ativo)
        $sql_programa = "SELECT 
                            titulo, 
                            numero_programa, 
                            categoria,
                            COALESCE(Duracao_em_minutos, duracao_prevista, 60) as duracao
                         FROM programas 
                         WHERE id = ?";
        
        $stmt_prog = $dbh->prepare($sql_programa);
        $stmt_prog->execute([$item['programa_id']]);
        $programa = $stmt_prog->fetch(PDO::FETCH_ASSOC);
        
        if (!$programa) {
            // Se programa não existir, usar valores padrão
            $programa = [
                'titulo' => 'Programa ' . $item['programa_id'],
                'numero_programa' => 'P' . $item['programa_id'],
                'categoria' => 'Geral',
                'duracao' => 60
            ];
        }
        
        // Buscar observação
        $observacao = 'Sem observação';
        if ($item['observacao_id']) {
            $sql_obs = "SELECT nome FROM observacoes WHERE id = ?";
            $stmt_obs = $dbh->prepare($sql_obs);
            $stmt_obs->execute([$item['observacao_id']]);
            $obs_result = $stmt_obs->fetch(PDO::FETCH_COLUMN);
            if ($obs_result) {
                $observacao = $obs_result;
            }
        }
        
        // Determinar ícone
        $icon = 'fas fa-tv';
        $categoria = strtolower($programa['categoria'] ?? '');
        
        if (strpos($categoria, 'jornal') !== false) $icon = 'fas fa-newspaper';
        elseif (strpos($categoria, 'esport') !== false) $icon = 'fas fa-futbol';
        elseif (strpos($categoria, 'mús') !== false) $icon = 'fas fa-music';
        elseif (strpos($categoria, 'educ') !== false) $icon = 'fas fa-graduation-cap';
        elseif (strpos($categoria, 'cult') !== false) $icon = 'fas fa-theater-masks';
        elseif (strpos($categoria, 'entreten') !== false) $icon = 'fas fa-film';
        
        // Determinar status
        $status = 'upcoming';
        $obs_lower = strtolower($observacao);
        
        if (strpos($obs_lower, 'direto') !== false) $status = 'live';
        elseif (strpos($obs_lower, 'repet') !== false || strpos($obs_lower, 'gravado') !== false) $status = 'recorded';
        
        // Determinar tipo
        $type = 'entertainment';
        if (strpos($categoria, 'jornal') !== false) $type = 'breaking-news';
        elseif (strpos($categoria, 'esport') !== false) $type = 'sports';
        elseif (strpos($categoria, 'educ') !== false || strpos($categoria, 'cult') !== false) $type = 'educational';
        
        // Criar descrição
        $descricao = "Programa {$programa['titulo']} transmitido pela Televisão de Moçambique.";
        
        $programs[] = [
            'id' => (int)$item['id'],
            'time' => $item['horario'],
            'title' => $programa['titulo'],
            'category' => $programa['categoria'],
            'description' => $descricao,
            'icon' => $icon,
            'status' => $status,
            'type' => $type,
            'duracao' => (int)$programa['duracao'],
            'numero_programa' => $programa['numero_programa'],
            'observacao' => $observacao,
            'programa_id' => (int)$item['programa_id']
        ];
    }
    
    sendResponse(true, [
        'date' => $data_request,
        'programs' => $programs,
        'total' => count($programs),
        'source' => 'database_real'
    ]);
    
} catch (Exception $e) {
    sendResponse(false, [], 'Erro no servidor: ' . $e->getMessage());
}
?>