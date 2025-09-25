<?php
//gerar_pdf_paciente_novo.php
session_start();
require_once 'conexao_db.php';
require_once 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$logoPath = 'imagens/logo Rumo Certo.jpg';

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Erro: ID do paciente não fornecido ou inválido.");
}
$id = (int)$_GET['id'];

try {
    $stmt = $pdo->prepare("SELECT * FROM pacientes WHERE id = ?");
    $stmt->execute([$id]);
    $paciente = $stmt->fetch(PDO::FETCH_OBJ);

    if (!$paciente) {
        die("Erro: Paciente não encontrado.");
    }
} catch (PDOException $e) {
    die("Erro ao buscar dados do paciente: " . $e->getMessage());
}

// Arrays para mapeamento de dados
$unidades = [1 => 'Masculina', 2 => 'Feminina', 3 => 'Unidade 3'];
$estados_civis = [1 => 'Solteiro', 2 => 'Casado', 3 => 'União Estável', 4 => 'Divorciado', 5 => 'Separado', 6 => 'Viúvo'];

// Montagem do HTML
ob_start();
?>
<!DOCTYPE html>
<html lang='pt-BR'>
<head>
    <meta charset='UTF-8'>
    <title>Documentação do Paciente</title>
    <style>
        @page { margin: 25px; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 10px; color: #333; }
        .logo-container { text-align: center; margin-bottom: 15px; }
        .logo-container img { max-width: 250px; max-height: 80px; }
        h1 { text-align: center; margin-bottom: 15px; font-size: 18px; border-bottom: 2px solid #0056b3; padding-bottom: 8px;}
        .table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .table td { border: 1px solid #ddd; padding: 5px; vertical-align: top; }
        .label { font-weight: bold; width: 180px; background-color: #f8f9fa; }
        .section-title { background-color: #007bff; color: white; padding: 6px; margin-top: 10px; margin-bottom: 8px; font-size: 12px; font-weight: bold; text-align: center; }
        .page-break { page-break-before: always; }
        /* ... outros estilos para o contrato ... */
    </style>
</head>
<body>
    <div class='logo-container'>
    <?php
    if (file_exists($logoPath)) {
        $imageData = base64_encode(file_get_contents($logoPath));
        $imageSrc = 'data:' . mime_content_type($logoPath) . ';base64,' . $imageData;
        echo "<img src='{$imageSrc}' alt='Logo do Hospital'>";
    }
    ?>
    </div>

    <h1>TERMO DE ADMISSÃO</h1>
    
    <div class='section-title'>Dados de Internação</div>
    <table class='table'>
        <tr>
            <td class='label'>Nome do Paciente:</td>
            <td colspan="3"><?= htmlspecialchars($paciente->nome_paciente); ?></td>
        </tr>
        <tr>
            <td class='label'>Unidade:</td>
            <td><?= htmlspecialchars($unidades[$paciente->unidade_id] ?? 'N/A'); ?></td>
            <td class='label'>Prontuário:</td>
            <td><?= htmlspecialchars($paciente->prontuario); ?></td>
        </tr>
        <tr>
            <td class='label'>Caixa:</td>
            <td><?= htmlspecialchars($paciente->caixa); ?></td>
            <td class='label'>Qtd. Dias:</td>
            <td><?= htmlspecialchars($paciente->qtd_dias); ?></td>
        </tr>
        <tr>
            <td class='label'>Regime de Internação:</td>
            <td><?= htmlspecialchars($paciente->regime_internacao); ?></td>
            <td class='label'>Caráter de Internação:</td>
            <td><?= htmlspecialchars($paciente->carater_internacao); ?></td>
        </tr>
        <tr>
            <td class='label'>Data de Internação:</td>
            <td><?= ($paciente->data_internacao ? date('d/m/Y', strtotime($paciente->data_internacao)) : 'N/A'); ?></td>
            <td class='label'>Hora de Internação:</td>
            <td><?= htmlspecialchars($paciente->hora_internacao); ?></td>
        </tr>
    </table>

    <div class='section-title'>Dados Pessoais do Paciente</div>
    <table class='table'>
        <tr>
            <td class='label'>Data de Nascimento:</td>
            <td><?= ($paciente->data_nascimento ? date('d/m/Y', strtotime($paciente->data_nascimento)) : 'N/A'); ?></td>
            <td class='label'>Estado Civil:</td>
            <td><?= htmlspecialchars($estados_civis[$paciente->estado_civil_id] ?? 'N/A'); ?></td>
        </tr>
        <tr>
            <td class='label'>CPF:</td>
            <td><?= htmlspecialchars($paciente->cpf_paciente); ?></td>
            <td class='label'>RG:</td>
            <td><?= htmlspecialchars($paciente->rg_paciente); ?></td>
        </tr>
        <tr>
            <td class='label'>Nome da Mãe:</td>
            <td colspan='3'><?= htmlspecialchars($paciente->nome_mae); ?></td>
        </tr>
        <tr>
            <td class='label'>Nome do Pai:</td>
            <td colspan='3'><?= htmlspecialchars($paciente->nome_pai); ?></td>
        </tr>
        <tr>
            <td class='label'>Possui Filhos?</td>
            <td><?= htmlspecialchars($paciente->filhos_paciente); ?></td>
            <td class='label'>Quantidade:</td>
            <td><?= htmlspecialchars($paciente->qtd_filhos); ?></td>
        </tr>
        <tr>
            <td class='label'>Nome do Cônjuge:</td>
            <td colspan='3'><?= htmlspecialchars($paciente->nome_do_conjugue); ?></td>
        </tr>
        <tr>
            <td class='label'>Endereço do Cônjuge:</td>
            <td colspan='3'><?= htmlspecialchars($paciente->endereco_conjugue); ?>, Bairro: <?= htmlspecialchars($paciente->bairro_conjugue); ?>, CEP: <?= htmlspecialchars($paciente->cep_conjugue); ?></td>
        </tr>
    </table>

    <div class='section-title'>Dados do Familiar / Responsável</div>
    <table class='table'>
        <tr>
            <td class='label'>Nome do Contato:</td>
            <td colspan='3'><?= htmlspecialchars($paciente->nome_familiar_responsavel); ?></td>
        </tr>
        <tr>
            <td class='label'>CPF do Contato:</td>
            <td><?= htmlspecialchars($paciente->cpf_familiar_responsavel); ?></td>
            <td class='label'>RG do Contato:</td>
            <td><?= htmlspecialchars($paciente->rg_familiar_responsavel); ?></td>
        </tr>
        <tr>
            <td class='label'>Telefone:</td>
            <td><?= htmlspecialchars($paciente->tel_familiar_responsavel); ?></td>
            <td class='label'>E-mail:</td>
            <td><?= htmlspecialchars($paciente->email_responsavel); ?></td>
        </tr>
        <tr>
            <td class='label'>Endereço do Contato:</td>
            <td colspan='3'><?= htmlspecialchars($paciente->endereco_responsavel); ?>, Bairro: <?= htmlspecialchars($paciente->bairro_responsavel); ?>, CEP: <?= htmlspecialchars($paciente->cep_responsavel); ?></td>
        </tr>
    </table>

    <div class='section-title'>Dados Clínicos</div>
    <table class='table'>
        <tr><td class='label'>Médico Responsável:</td><td colspan='3'><?= htmlspecialchars($paciente->medico_responsavel); ?></td></tr>
        <tr><td class='label'>HD / CID (Diagnóstico):</td><td colspan='3'><?= htmlspecialchars($paciente->hd_cid); ?></td></tr>
        <tr><td class='label'>Indicação Clínica:</td><td colspan='3'><?= nl2br(htmlspecialchars($paciente->indicacao_clinica)); ?></td></tr>
    </table>

    <div class='section-title'>Dados Financeiros / Plano de Saúde</div>
    <table class='table'>
        <tr>
            <td class='label'>Plano de Saúde:</td>
            <td><?= htmlspecialchars($paciente->plano_saude); ?></td>
            <td class='label'>Nº Carteirinha:</td>
            <td><?= htmlspecialchars($paciente->numero_carteirinha); ?></td>
        </tr>
        <tr>
            <td class='label'>Validade:</td>
            <td><?= ($paciente->data_validade_carteirinha ? date('d/m/Y', strtotime($paciente->data_validade_carteirinha)) : 'N/A'); ?></td>
            <td class='label'>Cartão Nacional de Saúde:</td>
            <td><?= htmlspecialchars($paciente->numero_cartao_nacional_saude); ?></td>
        </tr>
        <tr>
            <td class='label'>Observações Gerais:</td>
            <td colspan='3'><?= nl2br(htmlspecialchars($paciente->observacao_clinica)); ?></td>
        </tr>
    </table>
    <div class='page-break'></div>
    <div class='contract-body'>
        <h3 class='contract-title'>TERMO DE RESPONSABILIDADE E AUTORIZAÇÃO PARA INTERNAÇÃO</h3>
        <p>O paciente e/ou seu responsável abaixo assinados, autorizam, pelo presente, a internação do primeiro, nos termos abaixo especificados:</p>
        <ol type='a'>
            <li>O Hospital dispõe dos serviços abaixo relacionados, destinados a atender pacientes que, a critério médico, necessitam de internação, sendo eles: internação hospitalar, ambulatório multidisciplinar (Psicologia, Terapia Ocupacional, Assistência Social, Fisioterapia, Serviço de Nutrição e Educação Física).</li>
            <li>O hospital prestará atendimento médico-hospitalar ao paciente, de acordo com a boa técnica, respeitando seus critérios internos e utilizando-se de equipe especializada, que está autorizada, desde já, a praticar todos os procedimentos clínicos indicados, realizar exames e métodos diagnósticos complementares, ministrar medicamentos e proceder, enfim, todos os atos necessários ao perfeito atendimento.</li>
            <li>A proposta de Tratamento, Assistência Clínica, Medicamento(s) ou Procedimento(s) (exames) a(s) qual(is) o paciente será submetido, seus benefícios, riscos, complicações potenciais e alternativas serão explicadas durante os cuidados assistenciais pela equipe médica e multidisciplinar, sendo concedida ao paciente e/ou responsável oportunidade para perguntas e respostas, tudo visando o consentimento livre e esclarecido.</li>
            <li>Durante a internação, os acompanhantes e visitantes devem cumprir as normas estabelecidas no regulamento interno do hospital, assim como aqueles referentes ao controle de infecção do hospital, lavando as mãos com frequência, não ingerindo alimentos no quarto, com exceção das refeições fornecidas pelo hospital, quando for o caso.</li>
            <li>A infecção em ambiente hospitalar, como se sabe, muitas vezes é inevitável, apesar dos esforços e dos cuidados do hospital. Os cuidados acima descritos aliados aos controles dos riscos de infecção promovidos por nossa Comissão de Controle de Infecção Hospitalar (CCIH) são os instrumentos de que dispomos para a redução dos riscos tanto quanto possível.</li>
            <li>O Paciente e Responsável declaram estar ciente que o Hospital não possui qualquer envolvimento na relação contratual ajustada entre o paciente e a Operadora de Plano Privado de Assistência à Saúde, razão pela qual nenhuma responsabilidade será atribuída ao Hospital pela recusa ou falta de autorização da Operadora de Plano de Saúde em relação à prestação de serviços, seja total ou parcial.</li>
            <li>O Paciente e Responsável declaram conhecer a apólice/contrato de sua Operadora de Plano Privado de Assistência à Saúde, seus termos e condições, existência de períodos de carência e itens de cobertura, exclusão e restrição, razão pela qual assumem total e integral responsabilidade pelos respectivos pagamentos das despesas que não estejam englobadas em sua relação com a Operadora de Plano Privado de Assistência à Saúde.</li>
            <li>No caso de ocorrerem atendimentos de emergência, fica o Hospital autorizado a realizar procedimentos e exames independentemente de qualquer autorização ou formalidade do Paciente e Responsável neste sentido.</li>
            <li>O Responsável declara assumir total e completa responsabilidade pelo paciente a partir de sua entrada neste estabelecimento, declarando assumir, juntamente com o Paciente, a obrigação de pagamento de toda e qualquer despesa havida com o atendimento do paciente em sua internação, ou seja, todos os tratamentos que, a critério médico, forem imprescindíveis para a saúde do paciente, seja em decorrência do caráter particular atribuído ao atendimento, seja em relação à recusa total ou parcial da Operadora de Plano Privado de Assistência à Saúde ou ainda por dano de bem patrimonial resultante de dolo proposital.</li>
            <li>O Paciente e Responsável declaram ter ciência de que, caso as despesas apuradas não sejam cobertas ou reembolsadas pela Operadora de Plano Privado de Assistência à Saúde, serão consideradas despesas particulares e serão encaminhadas para pagamento do Paciente e Responsável, no prazo de 05 (cinco) dias.</li>
            <li>O Paciente e Responsável declaram ter ciência de que na hipótese de atraso no pagamento por culpa exclusiva do Paciente e Responsável será devida multa moratória equivalente a 2% (dois por cento), acrescido de juros de 1% (um por cento, tudo sobre o valor em atraso).</li>
            <li>O Paciente e Responsável declaram ter recebido, no momento de sua admissão, o Manual do Paciente e as Regras e Normas de Convívência, comprometendo-se a cumpri-los e a dar conhecimento aos seus familiares/visitantes.</li>
            <li>O Paciente e Responsável declaram ter ciência das normas e condições preestabelecidas pelo Hospital, tais como o cumprimento de horários internos do hospital, vedação legal para tabagismo no ambiente hospitalar, comportamento e conduta dos visitantes, que devem ser estritamente observadas durante a internação do paciente.</li>
            <li>O Hospital compartilhará as informações relativas à evolução do estado de saúde pessoalmente e mediante a autorização do paciente a(s) pessoa(s) por ele indicada(s).</li>
            <li>Paciente e/ou responsável concordam que toda e qualquer controvérsia decorrente da prestação de serviços hospitalares ora ajustada será processada perante o foro da cidade de Cabreúva do Estado de São Paulo.</li>
        </ol>
        <p class='final-declaration'>Declaro que li, compreendi, tive oportunidade de fazer perguntas, recebi explicações e concordo com todas as informações contidas neste instrumento.</p>
        
        <div class='signature-section'>
            <p style='text-align: right; margin-right: 50px;'>Data: <?=  date('d/m/Y'); ?></p>
            <table class='signature-table'>
                <tr>
                    <td class='signature-line'></td>
                </tr>
                <tr>
                    <td class='signature-label'>
                        <strong>PACIENTE:</strong> <?= htmlspecialchars($paciente->nome_paciente); ?><br>
                        <strong>CPF:</strong> <?= htmlspecialchars($paciente->cpf_paciente); ?>
                    </td>
                </tr>
                 <tr><td style='height: 25px;'></td></tr>
                <tr>
                    <td class='signature-line'></td>
                </tr>
                <tr>
                    <td class='signature-label'>
                        <strong>RESPONSÁVEL:</strong> <?= htmlspecialchars($paciente->nome_familiar_responsavel); ?><br>
                        <strong>CPF:</strong> <?= htmlspecialchars($paciente->cpf_familiar_responsavel); ?>
                        &nbsp;&nbsp;&nbsp;<strong>Telefone:</strong> <?= htmlspecialchars($paciente->tel_familiar_responsavel); ?><br>
                        <strong>Grau de Parentesco/Vínculo:</strong> _________________________________________________
                    </td>
                </tr>
            </table>
        </div>
    </div>
    </body>
</html>
<?php
$html = ob_get_clean();

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$fileName = "Documentacao_Completa_" . str_replace(' ', '_', $paciente->nome_paciente) . ".pdf";
$dompdf->stream($fileName, ["Attachment" => false]);
exit();
?>
