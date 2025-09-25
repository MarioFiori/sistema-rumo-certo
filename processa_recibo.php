<?php
// processa_recibo.php
session_start();
require_once 'conexao_db.php';
require_once 'vendor/autoload.php'; // Dompdf

use Dompdf\Dompdf;
use Dompdf\Options;

// Inclui a função para converter número em extenso
require_once 'includes/numeroParaExtenso.php'; 
try {
    // Defina o caminho para a sua imagem de logo
    $caminho_logo = 'imagens/Logo Rumo Certo2000x1000.png'; // <-- Altere para o caminho correto

    if (file_exists($caminho_logo)) {
        $tipo_logo = pathinfo($caminho_logo, PATHINFO_EXTENSION);
        $dados_logo = file_get_contents($caminho_logo);
        $logo_base64 = 'data:image/' . $tipo_logo . ';base64,' . base64_encode($dados_logo);
    } else {
        $logo_base64 = ''; // Deixa vazio se a imagem não for encontrada
    }
} catch (Exception $e) {
    // Se houver erro ao ler a imagem, define como vazio para não quebrar o script
    $logo_base64 = '';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { die("Acesso inválido."); }

// 1. COLETA E VALIDA OS DADOS
$recibo_data = [
    'valor' => (float)str_replace(',', '.', $_POST['valor'] ?? 0),
    'destinatario_nome' => trim($_POST['destinatario_nome'] ?? ''),
    'destinatario_cpf' => trim($_POST['destinatario_cpf'] ?? ''),
    'forma_pagamento' => $_POST['forma_pagamento'] ?? '',
    'referente_a' => trim($_POST['referente_a'] ?? ''),
];

// Validação básica
if (empty($recibo_data['valor']) || empty($recibo_data['destinatario_nome']) || empty($recibo_data['referente_a'])) {
    die("Erro: Todos os campos são obrigatórios.");
}

// 2. CONVERTE O VALOR PARA EXTENSO
$recibo_data['valor_extenso'] = numeroParaExtenso($recibo_data['valor']);

try {
    // 3. SALVA O RECIBO NO BANCO DE DADOS
    $sql = "INSERT INTO recibos (valor, valor_extenso, destinatario_nome, destinatario_cpf, forma_pagamento, referente_a) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $recibo_data['valor'],
        $recibo_data['valor_extenso'],
        $recibo_data['destinatario_nome'],
        $recibo_data['destinatario_cpf'],
        $recibo_data['forma_pagamento'],
        $recibo_data['referente_a']
    ]);

    // 4. GERA O PDF
    setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt', 'portuguese');
    date_default_timezone_set('America/Sao_Paulo');

    ob_start();
    include 'template_recibo.php';
    $html = ob_get_clean();

    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('defaultFont', 'DejaVu Sans');

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    
    $nome_arquivo = "Recibo_" . preg_replace('/[^a-zA-Z0-9-]/', '_', $recibo_data['destinatario_nome']);
    $dompdf->stream($nome_arquivo, ["Attachment" => false]);

} catch (Exception $e) {
    die("Ocorreu um erro: " . $e->getMessage());
}
