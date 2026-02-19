<?php
// test_api.php - PHP 5
header('Content-Type: text/html; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Teste de Conexão TVM - PHP 5</h2>";

$host = 'localhost';
$dbname = 'tvm_supervisao';
$username = 'root';
$password = 'M016HMXZ1980';

// Conexão estilo PHP 5
$conn = mysql_connect($host, $username, $password);

if (!$conn) {
    echo "<p style='color: red;'>❌ Erro ao conectar: " . mysql_error() . "</p>";
    echo "<p>Verifique:</p>";
    echo "<ul>";
    echo "<li>Servidor MySQL: $host</li>";
    echo "<li>Usuário: $username</li>";
    echo "<li>Senha: " . (empty($password) ? '(vazia)' : '***') . "</li>";
    echo "</ul>";
    exit;
}

echo "<p style='color: green;'>✅ Conexão MySQL OK!</p>";

// Selecionar banco
$db_selected = mysql_select_db($dbname, $conn);

if (!$db_selected) {
    echo "<p style='color: red;'>❌ Banco '$dbname' não encontrado</p>";
    
    // Listar bancos disponíveis
    echo "<h3>Bancos disponíveis:</h3>";
    $result = mysql_query("SHOW DATABASES");
    echo "<ul>";
    while ($row = mysql_fetch_array($result)) {
        echo "<li>" . $row[0] . "</li>";
    }
    echo "</ul>";
    mysql_close($conn);
    exit;
}

echo "<p style='color: green;'>✅ Banco '$dbname' selecionado</p>";

// Verificar tabelas
$tables = array('programacao_dia', 'programas', 'observacoes');
echo "<h3>Tabelas:</h3>";
echo "<ul>";

foreach ($tables as $table) {
    $result = mysql_query("SHOW TABLES LIKE '$table'");
    $exists = mysql_num_rows($result) > 0;
    
    if ($exists) {
        echo "<li style='color: green;'>✅ $table</li>";
        
        // Contar registros
        $count_result = mysql_query("SELECT COUNT(*) as total FROM $table");
        $count_row = mysql_fetch_assoc($count_result);
        echo "<small> (" . $count_row['total'] . " registros)</small>";
    } else {
        echo "<li style='color: red;'>❌ $table (não existe)</li>";
    }
}

echo "</ul>";

// Testar consulta de programação
$hoje = date('Y-m-d');
echo "<h3>Programação para hoje ($hoje):</h3>";

$sql = "SELECT COUNT(*) as total FROM programacao_dia WHERE data_programacao = '$hoje'";
$result = mysql_query($sql);

if ($result) {
    $row = mysql_fetch_assoc($result);
    echo "<p>Total de programas: " . $row['total'] . "</p>";
    
    if ($row['total'] > 0) {
        echo "<h4>Detalhes:</h4>";
        $sql_details = "SELECT 
                        TIME(pd.horario) as hora,
                        p.titulo,
                        p.categoria
                    FROM programacao_dia pd
                    LEFT JOIN programas p ON pd.programa_id = p.id
                    WHERE pd.data_programacao = '$hoje'
                    ORDER BY pd.horario ASC
                    LIMIT 10";
        
        $result_details = mysql_query($sql_details);
        
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Hora</th><th>Programa</th><th>Categoria</th></tr>";
        
        while ($detail = mysql_fetch_assoc($result_details)) {
            echo "<tr>";
            echo "<td>" . $detail['hora'] . "</td>";
            echo "<td>" . $detail['titulo'] . "</td>";
            echo "<td>" . $detail['categoria'] . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    }
} else {
    echo "<p style='color: red;'>Erro na consulta: " . mysql_error() . "</p>";
}

mysql_close($conn);
echo "<p style='color: green; margin-top: 20px;'>✅ Teste concluído!</p>";
?>