<?php
// processa_contrato_convenio.php
session_start();
require_once 'conexao_db.php';
require_once 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// ==========================================================
// CÓDIGO PARA PREPARAR O LOGO 
// ==========================================================
try {
    // IMPORTANTE: Altere para o caminho correto do seu arquivo de imagem
    $caminho_logo = 'imagens/Rumo Certo 1000x500.png'; 

    if (file_exists($caminho_logo)) {
        $tipo_logo = pathinfo($caminho_logo, PATHINFO_EXTENSION);
        $dados_logo = file_get_contents($caminho_logo);
        // Converte a imagem para o formato Base64
        $logo_base64 = 'data:image/' . $tipo_logo . ';base64,' . base64_encode($dados_logo);
    } else {
        $logo_base64 = ''; // Deixa vazio se a imagem não for encontrada
    }
} catch (Exception $e) {
    $logo_base64 = ''; // Garante que o script não quebre
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { die("Acesso inválido."); }
$paciente_id = filter_input(INPUT_POST, 'paciente_id', FILTER_VALIDATE_INT);
if (!$paciente_id) { die("ID do paciente inválido."); }

// Dados que vieram do formulário
$dados_contrato = [
    'acomodacao' => $_POST['acomodacao'] ?? '',
    'tipo_internacao' => $_POST['tipo_internacao'] ?? '',
    'vencimento_lavanderia' => $_POST['vencimento_lavanderia'] ?? '',
    'cidade_contrato' => $_POST['cidade_contrato'] ?? '',
    'data_contrato' => $_POST['data_contrato'] ?? date('Y-m-d'),
];
try {
    // 2. BUSCA OS DADOS DO PACIENTE NO BANCO
    $stmt = $pdo->prepare("SELECT * FROM pacientes WHERE id = ?");
    $stmt->execute([$paciente_id]);
    $paciente = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$paciente) { die("Paciente não encontrado."); }
    
    // 3. PREPARA O CONTEÚDO DO CONTRATO
    // Inicia o buffer para capturar o HTML
    ob_start();
    
    // Disponibiliza as variáveis para o arquivo de template
    // e inclui o template.
    include 'template_contrato_plano_saude.php';
    
    // Pega o HTML capturado para uma variável
    $html_contrato = ob_get_clean();

    // 4. GERA O PDF
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('defaultFont', 'DejaVu Sans');

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html_contrato);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    
    $nome_arquivo = "Contrato_Convenio_" . preg_replace('/[^a-zA-Z0-9-]/', '_', $paciente['nome_paciente']);
    $dompdf->stream($nome_arquivo, ["Attachment" => false]);

} catch (Exception $e) {
    die("Ocorreu um erro ao gerar o PDF: " . $e->getMessage());
}
