<?php
// conteudo_ficha_paciente.php
?>
<style>
    /* Define as margens da página */
    @page {
        /* Margens: superior, direita, inferior, esquerda */
        margin: 2.5cm 2cm 3cm 2cm;
    }

    body {
        font-family: Arial, sans-serif;
        font-size: 10pt;
        line-height: 1.4;
        /* Margem no topo do corpo para não ficar embaixo do header */
        margin-top: 1cm;
    }

    header {
        position: fixed;
        top: -1.5cm;
        left: 0;
        right: 0;
        height: 1cm;
        text-align: center;
        font-size: 9pt;
        color: #888;
        line-height: 1cm;
    }

    .logo-container {
        float: left;
        width: 2cm;
        /* Espaço horizontal aumentado para o logo */
    }

    .logo {
        max-width: 100%;
        max-height: 1cm;
        /* Altura máxima do logo aumentada */
    }

    .header-rectangle {
        background-color: #ffc000;
        /* Cor amarela/dourada */
        padding: 9px;
        width: 14cm;
        height: 1.1cm;
        float: right;
        /* Alinha o retângulo à direita */
    }

    .header-line {
        background-color: #196e9a;
        /* Cor azul */
        height: 0.1cm;
        clear: left;
        /* Garante que a linha fique abaixo dos elementos flutuantes */
    }

    footer {
        position: fixed;
        bottom: -2.5cm;
        /* Puxa o footer para a margem inferior */
        left: 0;
        right: 0;
        height: 2cm;
        font-size: 8pt;
        color: #444;
    }

    .footer-line {
        background-color: #196e9a;
        height: 0.1cm;
    }

    .footer-rectangle {
        background-color: #ffc000;
        width: 16.5cm;
        height: 1.1cm;
        padding: 4px 8px;
        box-sizing: border-box;
        line-height: 1.3;
    }


    h3,
    h4 {

        text-align: center;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    p {
        text-align: justify;
        line-height: 1.5;
        margin-bottom: 1em;
        text-indent: 10px;
        /* Recuo do parágrafo */
    }

    pl {
        text-align: justify;
        line-height: 1.8;
        margin-bottom: 1em;
        text-indent: 10px;
        /* Recuo do parágrafo */
    }

    .qualificacao {
        text-indent: 0;
        /* Sem recuo para o bloco de qualificação */
        margin-bottom: 1.5em;
        border: 1px solid #ccc;
        padding: 15px;
        border-radius: 5px;
        background-color: #f9f9f9;
    }

    .bloco-assinatura {
        margin-top: 80px;
        text-align: left;
        page-break-inside: avoid;
        /* Tenta evitar quebrar a assinatura entre páginas */
    }

    .quebra-pagina {
        page-break-after: always;
    }

    /* Estilos específicos para a ficha cadastral */
    h3.ficha-titulo {
        text-align: center;
        margin-bottom: 25px;
        text-transform: uppercase;
    }

    h4.section-title {
        margin-top: 20px;
        margin-bottom: 10px;
        border-bottom: 1px solid #ccc;
        padding-bottom: 5px;
    }

    .info-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 15px;
    }

    .info-table td {
        padding: 5px;
        vertical-align: top;
        border-bottom: 1px dotted #eee;
    }

    .info-table .label {
        font-weight: bold;
        width: 180px;
        padding-right: 80px;
    }

    /* NOVO: Label para campos curtos (ex: UF, Número) */
    .info-table .label-short {
        font-weight: bold;
        width: 80px;
        /* Largura menor */
        padding-left: 10px;
    }

    /* NOVO: Label que ocupa a linha toda (para textareas) */
   .info-table .label-full {
        font-weight: bold;
        display: block;
        /* Faz o label ocupar a linha inteira */
        margin-bottom: 5px;
        /* Adiciona um espaço abaixo */
    }
</style>

<body>
    <header>
        <!-- NOVO CONTAINER PARA O LOGO -->
        <div class="logo-container">
            <?php if (!empty($logo_base64)): ?>
                <img src="<?= $logo_base64; ?>" style="width: 55px; height: auto;">

            <?php endif; ?>
        </div>

        <!-- Elementos existentes -->
        <div class="header-rectangle"></div>
        <div class="header-line"></div>
    </header>

    <footer>

        <div class="footer-rectangle">
            <strong>MSPM Hospital Especializado Eireli</strong><br>
            <span style="font-size: 7.5pt;">
                <strong>Unidade I:</strong> Rua Desemb Luiz Carlos de Araújo, 2015, Pinhal, Cabreuva, SP | Telefone: 4529-5384 | CNPJ: 11.195.440/0001-68<br>
                <strong>Unidade II:</strong> Estrada do Barreiro, 415, Barreiro, Cabreúva, SP | Telefone: 4528-4828 | CNPJ: 11.195.440/0002-49
            </span>
        </div>
        <div class="footer-line"></div>
    </footer>



    <h3 class="ficha-titulo">Termo de admissão</h3>

    <h4 class="section-title">Dados do Paciente</h4>
    <table class="info-table">
        <tr>
            <td class="label">Nome Completo:</td>
            <td colspan="3"><?= htmlspecialchars($paciente['nome_paciente']); ?></td>
        </tr>
        <tr>
            <td class="label-short">Unidade:</td>
            <td><?= htmlspecialchars($unidades_options[$paciente['unidade_id']] ?? 'N/A'); ?></td>
            <td class="label-short">Prontuário:</td>
            <td><?= htmlspecialchars($paciente['prontuario']); ?></td>
            <td class="label-short">CX:</td>
            <td><?= htmlspecialchars($paciente['caixa']); ?></td>
        </tr>
        <tr>
            <td class="label">Data de Internação:</td>
            <td><?= date('d/m/Y', strtotime($paciente['data_internacao'])); ?></td>
            <td class="label-short">Hora:</td>
            <td><?= htmlspecialchars($paciente['hora_internacao']); ?></td>
        </tr>
    </table>

    <h4 class="section-title">Dados Pessoais</h4>
    <table class="info-table">
        <tr>
            <td class="label">Data de Nascimento:</td>
            <td><?= date('d/m/Y', strtotime($paciente['data_nascimento'])); ?></td>
            <td class="label-short">CPF:</td>
            <td><?= htmlspecialchars($paciente['cpf_paciente']); ?></td>
            <td class="label-short">RG:</td>
            <td><?= htmlspecialchars($paciente['rg_paciente']); ?></td>
            <td class="label-short">Estado Civil:</td>
        </tr>
        <tr>
            <td><?= htmlspecialchars($paciente[$paciente['estado_civil_id']] ?? 'N/A'); ?></td>
        </tr>
        <tr>
            <td><?= htmlspecialchars($paciente[$paciente['estado_civil_id']] ?? 'N/A'); ?></td>
        </tr>
        <tr>
            <td class="label">Mãe:</td>
            <<td><?= htmlspecialchars($paciente['nome_mae']); ?></td>
        </tr>
        <tr>
            <td class="label">Pai:</td>
            <td><?= htmlspecialchars($paciente['nome_pai']); ?></td>
        </tr>

    </table>

    <h4 class="section-title">Responsável Financeiro</h4>
    <table class="info-table">
        <tr>
            <td class="label">Nome:</td>
            <td colspan="3"><?= htmlspecialchars($paciente['nome_familiar_responsavel']); ?></td>
        </tr>
        <tr>
            <td class="label">CPF:</td>
            <td><?= htmlspecialchars($paciente['cpf_familiar_responsavel']); ?></td>
            <td class="label">Telefone:</td>
            <td><?= htmlspecialchars($paciente['tel_familiar_responsavel']); ?></td>
        </tr>
        <td class="label">Endereço:</td>
        <td colspan="3">
            <?= htmlspecialchars($paciente['endereco_responsavel'] ?? ''); ?>,<?= htmlspecialchars($paciente['numero'] ?? ''); ?>,<?= htmlspecialchars($paciente['complemento'] ?? ''); ?>,
            Bairro: <?= htmlspecialchars($paciente['bairro_responsavel'] ?? ''); ?>,
            <?= htmlspecialchars($paciente['cidade_responsavel'] ?? ''); ?>/<?= htmlspecialchars($paciente['uf_responsavel'] ?? ''); ?>
            - CEP: <?= htmlspecialchars($paciente['cep_responsavel'] ?? ''); ?>
        </td>
    </table>

    <h4 class="section-title">Dados do Convênio</h4>
    <table class="info-table">
        <tr>
            <td class="label">Plano de Saúde:</td>
            <td><?= htmlspecialchars($plano_de_saude_options[$paciente['plano_saude']] ?? 'Particular'); ?></td>
            <td class="label">Nº Carteirinha:</td>
            <td><?= htmlspecialchars($paciente['numero_carteirinha']); ?></td>
        </tr>
    </table>
</body>