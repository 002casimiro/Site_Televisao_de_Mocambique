<?php
// Incluir conexão com banco de dados
require_once 'dbcoon.php';

header('Content-Type: application/json; charset=utf-8');

try {
    // Verificar se foi passada uma data específica, senão usar data atual
    $data_programacao = isset($_GET['data']) ? $_GET['data'] : date('Y-m-d');
    
    // Buscar programação do dia específico com JOIN nas tabelas relacionadas
    $sql = "SELECT 
                pd.id,
                pd.data_programacao,
                TIME_FORMAT(pd.horario, '%H:%i') as horario_formatado,
                p.id as programa_id,
                p.numero_programa,
                p.titulo as programa_titulo,
                p.duracao_prevista,
                p.Duracao_em_minutos,
                p.categoria,
                p.hora_inicio,
                o.id as observacao_id,
                o.nome as observacao_nome
            FROM programacao_dia pd
            LEFT JOIN programas p ON pd.programa_id = p.id
            LEFT JOIN observacoes o ON pd.observacao_id = o.id
            WHERE pd.data_programacao = :data_programacao
            AND p.ativo = 1
            ORDER BY pd.horario ASC";
    
    $stmt = $dbh->prepare($sql);
    $stmt->bindParam(':data_programacao', $data_programacao, PDO::PARAM_STR);
    $stmt->execute();
    
    $programacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Formatar os dados para o frontend
    $formattedData = [];
    foreach ($programacoes as $programa) {
        $formattedData[] = [
            'id' => $programa['id'],
            'time' => $programa['horario_formatado'],
            'title' => $programa['programa_titulo'],
            'category' => $programa['categoria'] ?: 'Entretenimento',
            'description' => $this->getProgramDescription($programa['categoria'], $programa['programa_titulo']),
            'icon' => $this->getProgramIcon($programa['categoria']),
            'status' => $this->getStatusFromObservacao($programa['observacao_nome']),
            'type' => $this->getProgramType($programa['categoria']),
            'duracao' => $programa['Duracao_em_minutos'] ?: $programa['duracao_prevista'] ?: 60,
            'numero_programa' => $programa['numero_programa'],
            'observacao' => $programa['observacao_nome'],
            'programa_id' => $programa['programa_id']
        ];
    }
    
    // Buscar também programas futuros (próximos 7 dias)
    $future_date = date('Y-m-d', strtotime('+7 days'));
    $sql_future = "SELECT DISTINCT pd.data_programacao 
                   FROM programacao_dia pd
                   WHERE pd.data_programacao > :today 
                   AND pd.data_programacao <= :future_date
                   ORDER BY pd.data_programacao ASC
                   LIMIT 5";
    
    $stmt_future = $dbh->prepare($sql_future);
    $stmt_future->bindParam(':today', $data_programacao, PDO::PARAM_STR);
    $stmt_future->bindParam(':future_date', $future_date, PDO::PARAM_STR);
    $stmt_future->execute();
    
    $future_dates = $stmt_future->fetchAll(PDO::FETCH_COLUMN, 0);
    
    echo json_encode([
        'success' => true,
        'date' => $data_programacao,
        'programs' => $formattedData,
        'total' => count($formattedData),
        'future_dates' => $future_dates,
        'has_data' => count($formattedData) > 0
    ]);
    
} catch (PDOException $e) {
    error_log('Erro na API de programação: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao buscar programação',
        'programs' => [],
        'future_dates' => [],
        'has_data' => false
    ]);
}

// Função para gerar descrição baseada na categoria e título
function getProgramDescription($categoria, $titulo) {
    $descriptions = [
        'Jornalismo' => "Programa jornalístico com as últimas notícias e análises.",
        'Informativo' => "Programa informativo com conteúdo relevante para a comunidade.",
        'Entretenimento' => "Programa de entretenimento para toda a família.",
        'Cultural' => "Programa cultural que celebra tradições moçambicanas.",
        'Esportes' => "Cobertura dos principais eventos desportivos.",
        'Educativo' => "Conteúdo educativo para todas as idades."
    ];
    
    $desc = isset($descriptions[$categoria]) ? $descriptions[$categoria] : 
           "Programa {$titulo} transmitido pela Televisão de Moçambique.";
    
    return $desc;
}

// Função para determinar ícone baseado na categoria
function getProgramIcon($categoria) {
    $iconMap = [
        'Jornalismo' => 'fas fa-newspaper',
        'Informativo' => 'fas fa-info-circle',
        'Entretenimento' => 'fas fa-film',
        'Cultural' => 'fas fa-music',
        'Esportes' => 'fas fa-futbol',
        'Educativo' => 'fas fa-graduation-cap'
    ];
    
    return isset($iconMap[$categoria]) ? $iconMap[$categoria] : 'fas fa-tv';
}

// Função para determinar status baseado na observação
function getStatusFromObservacao($observacao) {
    $statusMap = [
        'Direto' => 'live',
        'Repeticao' => 'recorded',
        'Gravado' => 'recorded',
        'Deferido' => 'upcoming'
    ];
    
    $observacao_lower = strtolower($observacao);
    
    if (strpos($observacao_lower, 'direto') !== false) return 'live';
    if (strpos($observacao_lower, 'repeticao') !== false || 
        strpos($observacao_lower, 'gravado') !== false) return 'recorded';
    if (strpos($observacao_lower, 'deferido') !== false) return 'upcoming';
    
    return 'upcoming';
}

// Função para determinar o tipo de programa baseado na categoria
function getProgramType($categoria) {
    $typeMap = [
        'Jornalismo' => 'breaking-news',
        'Informativo' => 'news',
        'Entretenimento' => 'entertainment',
        'Cultural' => 'educational',
        'Esportes' => 'sports',
        'Educativo' => 'educational'
    ];
    
    return isset($typeMap[$categoria]) ? $typeMap[$categoria] : 'entertainment';
}
?>