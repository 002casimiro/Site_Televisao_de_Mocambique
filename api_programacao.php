<?php
// api_programacao.php - VERSÃO OTIMIZADA
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Configuração de erros (desativar em produção)
error_reporting(E_ALL);
ini_set('display_errors', 0); // Mudar para 0 em produção
ini_set('log_errors', 1);
ini_set('error_log', 'php_errors.log');

date_default_timezone_set('Africa/Maputo');

// Adicionar verificação para requisições OPTIONS (CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Função para enviar resposta JSON padronizada
function sendResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    exit();
}

// Função para log de erros
function logError($message, $context = []) {
    error_log(date('Y-m-d H:i:s') . ' - ' . $message . ' - Context: ' . print_r($context, true));
}

try {
    // Configuração da conexão
    $host = 'localhost';
    $dbname = 'tvm_supervisao';
    $username = 'root';
    $password = 'M016HMXZ1980';
    
    // Tentar conexão
    $conn = mysqli_connect($host, $username, $password, $dbname);
    
    if (!$conn) {
        throw new Exception('Erro de conexão com o banco de dados: ' . mysqli_connect_error());
    }
    
    // Configurar charset
    if (!mysqli_set_charset($conn, "utf8mb4")) {
        throw new Exception('Erro ao configurar charset: ' . mysqli_error($conn));
    }
    
    // Data atual
    $hoje = date('Y-m-d');
    $hora_atual = date('H:i:s');
    
    // DEBUG: Log para verificar valores
    logError('DEBUG - Data atual', ['data' => $hoje, 'hora' => $hora_atual]);
    
    // Consulta SQL com LEFT JOIN para evitar perda de dados
    $sql = "SELECT 
                pd.id as programacao_id,
                TIME(pd.horario) as hora,
                DATE_FORMAT(pd.horario, '%H:%i') as hora_formatada,
                p.titulo,
                p.numero_programa,
                p.duracao_prevista,
                p.categoria,
                p.ativo,
                pd.data_programacao
            FROM programacao_dia pd
            LEFT JOIN programas p ON pd.programa_id = p.id
            WHERE pd.data_programacao = ?
            AND (p.ativo = 1 OR p.ativo IS NULL)
            ORDER BY pd.horario ASC";
    
    $stmt = mysqli_prepare($conn, $sql);
    
    if (!$stmt) {
        throw new Exception('Erro ao preparar consulta: ' . mysqli_error($conn));
    }
    
    // Bind do parâmetro
    mysqli_stmt_bind_param($stmt, "s", $hoje);
    
    // Executar
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception('Erro ao executar consulta: ' . mysqli_stmt_error($stmt));
    }
    
    // Obter resultado
    $result = mysqli_stmt_get_result($stmt);
    
    if (!$result) {
        throw new Exception('Erro ao obter resultado: ' . mysqli_error($conn));
    }
    
    // Verificar número de linhas
    $num_rows = mysqli_num_rows($result);
    logError('DEBUG - Linhas retornadas', ['count' => $num_rows]);
    
    // Categorias base
    $categorias_base = [
        'Informativo' => [
            'icon' => 'fas fa-newspaper',
            'color' => '#FF6B00',
            'subtitle' => 'Notícias e Jornais'
        ],
        'Desporto' => [
            'icon' => 'fas fa-futbol',
            'color' => '#00CC00',
            'subtitle' => 'Eventos Esportivos'
        ],
        'Entretenimento' => [
            'icon' => 'fas fa-tv',
            'color' => '#FF00FF',
            'subtitle' => 'Séries e Shows'
        ],
        'Culturais' => [
            'icon' => 'fas fa-theater-masks',
            'color' => '#FFCC00',
            'subtitle' => 'Arte e Cultura'
        ],
        'Documentares' => [
            'icon' => 'fas fa-file-video',
            'color' => '#0066CC',
            'subtitle' => 'Documentários'
        ],
        'Juvenis' => [
            'icon' => 'fas fa-child',
            'color' => '#FF3366',
            'subtitle' => 'Programas para Jovens'
        ],
        'Musicais' => [
            'icon' => 'fas fa-music',
            'color' => '#9933CC',
            'subtitle' => 'Música e Shows'
        ],
        'Publicidade' => [
            'icon' => 'fas fa-ad',
            'color' => '#FF9900',
            'subtitle' => 'Intervalos Comerciais'
        ]
    ];
    
    $programas = [];
    $programas_por_categoria = [];
    $categorias_com_programas = [];
    
    while ($row = mysqli_fetch_assoc($result)) {
        // DEBUG: Log de cada linha
        logError('DEBUG - Linha do banco', $row);
        
        // Verificar dados essenciais
        if (empty($row['hora']) && empty($row['hora_formatada'])) {
            logError('Linha ignorada - hora vazia', $row);
            continue;
        }
        
        // Usar hora formatada se disponível, caso contrário formatar
        $hora_formatada = !empty($row['hora_formatada']) 
            ? $row['hora_formatada'] 
            : (!empty($row['hora']) ? substr($row['hora'], 0, 5) : '00:00');
        
        $categoria = !empty($row['categoria']) ? trim($row['categoria']) : 'Geral';
        $duracao = !empty($row['duracao_prevista']) ? intval($row['duracao_prevista']) : 60;
        $titulo = !empty($row['titulo']) ? htmlspecialchars($row['titulo'], ENT_QUOTES, 'UTF-8') : 'Programa não especificado';
        
        // Determinar status
        $status = 'upcoming';
        $hora_programa = $row['hora'] ?? '00:00:00';
        
        try {
            $hora_prog_obj = new DateTime($hora_programa);
            $hora_atual_obj = new DateTime($hora_atual);
            
            if ($hora_prog_obj < $hora_atual_obj) {
                $status = 'recorded';
            } else {
                $diferenca = $hora_prog_obj->getTimestamp() - $hora_atual_obj->getTimestamp();
                if ($diferenca >= 0 && $diferenca < 1800) { // 30 minutos = 1800 segundos
                    $status = 'live';
                }
            }
        } catch (Exception $e) {
            logError('Erro na comparação de hora', [
                'hora_programa' => $hora_programa,
                'hora_atual' => $hora_atual,
                'erro' => $e->getMessage()
            ]);
            
            // Fallback simples
            if ($hora_programa < $hora_atual) {
                $status = 'recorded';
            }
        }
        
        // Criar objeto programa
        $programa = [
            'id' => $row['programacao_id'] ?? uniqid(),
            'time' => $hora_formatada,
            'title' => $titulo,
            'numero' => $row['numero_programa'] ?? '',
            'duracao' => $duracao,
            'categoria' => $categoria,
            'status' => $status,
            'icon' => $categorias_base[$categoria]['icon'] ?? 'fas fa-tv',
            'color' => $categorias_base[$categoria]['color'] ?? '#666666'
        ];
        
        $programas[] = $programa;
        
        // Agrupar por categoria
        if (!isset($programas_por_categoria[$categoria])) {
            $programas_por_categoria[$categoria] = [];
        }
        $programas_por_categoria[$categoria][] = $programa;
        
        // Marcar categoria como presente
        if (!in_array($categoria, $categorias_com_programas)) {
            $categorias_com_programas[] = $categoria;
        }
    }
    
    // Liberar recursos
    mysqli_free_result($result);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    
    // DEBUG: Log das categorias encontradas
    logError('DEBUG - Categorias com programas', $categorias_com_programas);
    
    // Preparar categorias para resposta
    $categorias = [];
    foreach ($categorias_base as $cat_nome => $cat_info) {
        $tem_programas = in_array($cat_nome, $categorias_com_programas);
        
        $categorias[$cat_nome] = [
            'nome' => $cat_nome,
            'icon' => $cat_info['icon'],
            'color' => $cat_info['color'],
            'subtitle' => $cat_info['subtitle'],
            'tem_programas' => $tem_programas,
            'quantidade' => $tem_programas ? count($programas_por_categoria[$cat_nome] ?? []) : 0
        ];
    }
    
    // Adicionar categoria "Geral" se existir
    if (in_array('Geral', $categorias_com_programas)) {
        $categorias['Geral'] = [
            'nome' => 'Geral',
            'icon' => 'fas fa-tv',
            'color' => '#666666',
            'subtitle' => 'Programas diversos',
            'tem_programas' => true,
            'quantidade' => count($programas_por_categoria['Geral'] ?? [])
        ];
    }
    
    // Resposta final
    $response = [
        'success' => true,
        'timestamp' => time(),
        'date' => $hoje,
        'date_formatted' => date('d/m/Y'),
        'current_time' => date('H:i'),
        'total_programs' => count($programas),
        'categorias' => $categorias,
        'programas_por_categoria' => $programas_por_categoria,
        'all_programs' => $programas,
        'debug_info' => [
            'rows_found' => $num_rows,
            'programs_processed' => count($programas),
            'categories_found' => count($categorias_com_programas)
        ]
    ];
    
    sendResponse($response);
    
} catch (Exception $e) {
    // Em caso de erro
    logError('Erro na API de programação', [
        'erro' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ]);
    
    $error_response = [
        'success' => false,
        'message' => 'Erro ao buscar programação',
        'error_details' => (ini_get('display_errors') == 1) ? $e->getMessage() : 'Erro interno do servidor',
        'programs' => [],
        'categorias' => [],
        'programas_por_categoria' => [],
        'all_programs' => [],
        'total_programs' => 0,
        'has_data' => false,
        'timestamp' => time()
    ];
    
    sendResponse($error_response, 500);
}
?>