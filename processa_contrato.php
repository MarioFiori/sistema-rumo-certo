<?php
// processa_contrato.php
session_start();
require_once 'conexao_db.php';

// 1. INCLUI O AUTOLOAD DO COMPOSER PARA USAR O DOMPDF
require_once 'vendor/autoload.php';

// Define os "imports" para as classes do Dompdf
use Dompdf\Dompdf;
use Dompdf\Options;

try {
    // Defina o caminho para a sua imagem de logo
    $caminho_logo = 'imagens/Logo Rumo Certo1000x500 Inferior Direito.png'; // <-- Altere para o caminho correto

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
// 2. COLETA E VALIDA OS DADOS DO FORMULÁRIO E DO BANCO
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Acesso inválido.");
}

$paciente_id = filter_input(INPUT_POST, 'paciente_id', FILTER_VALIDATE_INT);
if (!$paciente_id) {
    die("ID do paciente inválido.");
}

// Guarda os dados específicos do contrato que vieram do formulário
$dados_contrato = [
    'periodo_tratamento' => $_POST['periodo_tratamento'] ?? 'N/A',
    'valor_diaria'       => number_format((float)str_replace(',', '.', $_POST['valor_diaria'] ?? 0), 2, ',', '.'),
    'cidade_contrato'    => $_POST['cidade_contrato'] ?? 'Cabreúva-SP',
    'data_contrato'      => $_POST['data_contrato'] ?? date('Y-m-d'),
    'nome_testemunha_1'  => $_POST['nome_testemunha_1'] ? trim($_POST['nome_testemunha_1']) : '_________________________',
    'rg_testemunha_1'    => $_POST['rg_testemunha_1'] ? trim($_POST['rg_testemunha_1']) : '_________________________',
    'nome_testemunha_2'  => $_POST['nome_testemunha_2'] ? trim($_POST['nome_testemunha_2']) : '_________________________',
    'rg_testemunha_2'    => $_POST['rg_testemunha_2'] ? trim($_POST['rg_testemunha_2']) : '_________________________',
	'anexo_I' => $_POST['anexo_I'] ?? 'N/A'
];

try {
    // Busca os dados completos do paciente no banco
    $stmt = $pdo->prepare("SELECT * FROM pacientes WHERE id = ?");
    $stmt->execute([$paciente_id]);
    $paciente = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$paciente) {
        die("Paciente não encontrado para gerar o contrato.");
    }
    
    // 3. FORMATA AS DATAS PARA FICAREM POR EXTENSO (MAIS PROFISSIONAL)
    // Configura o PHP para usar o idioma Português do Brasil
    setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt', 'portuguese');
    date_default_timezone_set('America/Sao_Paulo');

    $dados_contrato['data_internacao_extenso'] = strftime('%d de %B de %Y', strtotime($paciente['data_internacao']));
    $dados_contrato['local_e_data_extenso'] = $dados_contrato['cidade_contrato'] . ", " . strftime('%d de %B de %Y', strtotime($dados_contrato['data_contrato']));

    // 4. PROCESSA O "MOLDE" DO CONTRATO
    ob_start(); // Inicia o buffer de saída: tudo que seria impresso na tela fica guardado na memória
    include 'template_contrato.php'; // Inclui o nosso "molde", que agora tem acesso às variáveis $paciente e $dados_contrato
    $html = ob_get_clean(); // Pega todo o conteúdo do buffer para a variável $html e limpa o buffer

    // 5. CONFIGURA E GERA O PDF COM DOMPDF
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('defaultFont', 'DejaVu Sans'); // Fonte que suporta acentuação e caracteres especiais

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait'); // Define o tamanho do papel como A4, orientação retrato
    $dompdf->render(); // Renderiza o HTML como PDF
    
    // 6. ENVIA O PDF PARA O NAVEGADOR
    // Cria um nome de arquivo seguro, ex: "Contrato_Joao_da_Silva.pdf"
    $nome_arquivo_seguro = "Contrato_" . preg_replace('/[^a-zA-Z0-9-]/', '_', $paciente['nome_paciente']);
    $dompdf->stream($nome_arquivo_seguro, ["Attachment" => false]); // "false" abre no navegador, "true" força o download

} catch (Exception $e) { // Captura erros do banco ou do Dompdf
    die("Ocorreu um erro ao gerar o PDF: " . $e->getMessage());
}