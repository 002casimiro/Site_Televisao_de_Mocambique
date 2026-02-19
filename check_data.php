<?php
// check_data.php - Verificar dados no banco
include('includes/dbconn.php');

header('Content-Type: text/html; charset=utf-8');

echo "<h2>Verificação de Dados no Banco</h2>";

try {
    $data_hoje = '2025-11-08'; // Substitua pela data de hoje
    
    echo "<h3>Data: $data_hoje</h3>";
    
    // 1. Verificar quantos programas há na programacao_dia
    $sql1 = "SELECT COUNT(*) as total FROM programacao_dia WHERE data_programacao = ?";
    $stmt1 = $dbh->prepare($sql1);
    $stmt1->execute([$data_hoje]);
    $result1 = $stmt1->fetch(PDO::FETCH_ASSOC);
    
    echo "<p><strong>Total de registros em programacao_dia:</strong> " . $result1['total'] . "</p>";
    
    if ($result1['total'] > 0) {
        // 2. Listar todos os programas do dia
        $sql2 = "SELECT 
                    pd.id,
                    TIME_FORMAT(pd.horario, '%H:%i') as horario,
                    pd.programa_id,
                    pd.observacao_id,
                    p.titulo,
                    p.numero_programa,
                    p.categoria,
                    p.Duracao_em_minutos,
                    o.nome as observacao
                 FROM programacao_dia pd
                 LEFT JOIN programas p ON pd.programa_id = p.id
                 LEFT JOIN observacoes o ON pd.observacao_id = o.id
                 WHERE pd.data_programacao = ?
                 ORDER BY pd.horario";
        
        $stmt2 = $dbh->prepare($sql2);
        $stmt2->execute([$data_hoje]);
        $programas = $stmt2->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<h4>Programas encontrados:</h4>";
        echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
        echo "<tr style='background: #f2f2f2;'>
                <th>ID</th>
                <th>Horário</th>
                <th>Programa ID</th>
                <th>Título</th>
                <th>Código</th>
                <th>Categoria</th>
                <th>Duração</th>
                <th>Observação</th>
              </tr>";
        
        foreach ($programas as $p) {
            echo "<tr>";
            echo "<td>" . $p['id'] . "</td>";
            echo "<td><strong>" . $p['horario'] . "</strong></td>";
            echo "<td>" . $p['programa_id'] . "</td>";
            echo "<td>" . $p['titulo'] . "</td>";
            echo "<td>" . $p['numero_programa'] . "</td>";
            echo "<td>" . $p['categoria'] . "</td>";
            echo "<td>" . $p['Duracao_em_minutos'] . " min</td>";
            echo "<td>" . $p['observacao'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: orange;'>⚠️ Nenhum programa encontrado para esta data!</p>";
        
        // Mostrar datas disponíveis
        echo "<h4>Datas disponíveis no banco:</h4>";
        $sql_dates = "SELECT DISTINCT data_programacao FROM programacao_dia ORDER BY data_programacao DESC LIMIT 10";
        $stmt_dates = $dbh->query($sql_dates);
        $datas = $stmt_dates->fetchAll(PDO::FETCH_COLUMN, 0);
        
        if (count($datas) > 0) {
            echo "<ul>";
            foreach ($datas as $data) {
                // Contar programas nesta data
                $sql_count = "SELECT COUNT(*) as count FROM programacao_dia WHERE data_programacao = ?";
                $stmt_count = $dbh->prepare($sql_count);
                $stmt_count->execute([$data]);
                $count = $stmt_count->fetch(PDO::FETCH_ASSOC)['count'];
                
                echo "<li>" . $data . " - " . $count . " programas";
                if ($data == date('Y-m-d')) {
                    echo " (HOJE)";
                }
                echo "</li>";
            }
            echo "</ul>";
        } else {
            echo "<p style='color: red;'>❌ Nenhuma data com programação no banco!</p>";
        }
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Erro PDO: " . $e->getMessage() . "</p>";
}
?>