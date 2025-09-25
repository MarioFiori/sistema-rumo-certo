<?php
session_start();
require_once 'conexao_db.php';
require_once 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['paciente_ids'])) {
    die("Nenhum paciente selecionado.");
}

// Limpa os IDs para garantir que são apenas números
$paciente_ids = array_filter($_POST['paciente_ids'], 'is_numeric');

if (empty($paciente_ids)) {
    die("Nenhum ID de paciente válido foi selecionado.");
}

try {
    // Cria uma string de placeholders (?) para a cláusula IN
    $placeholders = implode(',', array_fill(0, count($paciente_ids), '?'));
    
    // Busca os nomes dos pacientes selecionados
    $sql = "SELECT nome_paciente, cod_interno FROM pacientes WHERE id IN ($placeholders) ORDER BY nome_paciente ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($paciente_ids);
    $pacientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erro ao buscar dados dos pacientes: " . $e->getMessage());
}

// --- MONTAGEM DO HTML PARA O PDF ---
$html = "
<!DOCTYPE html>
<html lang='pt-BR'>
<head>
    <meta charset='UTF-8'>
    <title>Etiquetas de Medicação</title>
    <style>
        /* Reset de margens e padding para a folha A4 */
        @page { margin: 1cm; }
        body { font-family: Arial, sans-serif; font-size: 10pt; }

        /* A tabela que cria a nossa grelha de etiquetas */
        .etiquetas-tabela {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 4px; /* Espaçamento vertical entre as etiquetas */
        }

        /* Cada célula da tabela é uma etiqueta */
        .etiqueta-celula {
            width: 33.33%; /* Para 3 colunas */
            height: 2.54cm; /* Altura padrão de muitas etiquetas */
            border: 1px dotted #ccc; /* Borda pontilhada para facilitar o corte */
            padding: 5px;
            vertical-align: top;
            overflow: hidden;
        }

        .nome-paciente {
            font-weight: bold;
            font-size: 11pt;
            margin: 0 0 5px 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis; /* Adiciona '...' se o nome for muito grande */
        }
        
        .horario {
            margin: 4px 0;
        }
    </style>
</head>
<body>
    <table class='etiquetas-tabela'>
        <tr>";

$contador = 0;
foreach ($pacientes as $paciente) {
    for ($i = 0; $i < 3; $i++) { // Gera 3 etiquetas para cada paciente
        if ($contador > 0 && $contador % 3 == 0) {
            $html .= "</tr><tr>"; // Fecha a linha antiga e abre uma nova a cada 3 etiquetas
        }

        $html .= "<td class='etiqueta-celula'>
                    <div class='nome-paciente'>" . htmlspecialchars($paciente['nome_paciente']) . "</div>
                    <div class='horario'>[ &nbsp; ] Manhã</div>
                    <div class='horario'>[ &nbsp; ] Tarde</div>
                    <div class='horario'>[ &nbsp; ] Noite</div>
                  </td>";
        $contador++;
    }
}

// Completa a última linha com células vazias se necessário
while ($contador % 3 != 0) {
    $html .= "<td class='etiqueta-celula'></td>";
    $contador++;
}

$html .= "</tr>
    </table>
</body>
</html>";

// --- GERAÇÃO DO PDF ---
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$nome_arquivo = "Etiquetas_Medicacao_" . date('Y-m-d') . ".pdf";
$dompdf->stream($nome_arquivo, ["Attachment" => false]);
exit();
