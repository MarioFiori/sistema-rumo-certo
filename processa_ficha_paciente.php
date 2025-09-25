<?php
// processa_ficha_paciente.php
session_start();
require_once 'conexao_db.php';
require_once 'includes/options.php'; // Inclui os arrays de opções para traduzir os IDs
require_once 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// 1. VALIDA O ID DO PACIENTE
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("ID do paciente inválido.");
}
$paciente_id = (int)$_GET['id'];

try {
    // 2. BUSCA OS DADOS COMPLETOS DO PACIENTE
    $stmt = $pdo->prepare("SELECT * FROM pacientes WHERE id = ?");
    $stmt->execute([$paciente_id]);
    $paciente = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$paciente) {
        die("Paciente não encontrado.");
    }

    // 3. PREPARA O LOGO
    $caminho_logo = 'imagens/Logo Rumo Certo 2.png'; // <-- Altere para o caminho do seu logo
    if (file_exists($caminho_logo)) {
        $tipo_logo = pathinfo($caminho_logo, PATHINFO_EXTENSION);
        $dados_logo = file_get_contents($caminho_logo);
        $logo_base64 = 'data:image/' . $tipo_logo . ';base64,' . base64_encode($dados_logo);
    } else {
        $logo_base64 = '';
    }

    // 4. DEFINE O ARQUIVO DE CONTEÚDO
  

    // 5. GERA O HTML COMPLETO USANDO O MOLDE BASE
    ob_start();
    include 'conteudo_ficha_paciente.php';
    $html_final = ob_get_clean();

    // 6. GERA O PDF
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('defaultFont', 'DejaVu Sans');

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html_final);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    
    $nome_arquivo = "Ficha_Cadastral_" . preg_replace('/[^a-zA-Z0-9-]/', '_', $paciente['nome_paciente']);
    $dompdf->stream($nome_arquivo, ["Attachment" => true]); // false para abrir no navegador

} catch (Exception $e) {
    die("Ocorreu um erro ao gerar o PDF da ficha: " . $e->getMessage());
}
