<?php
// template_contrato.php - Versão com formatação melhorada

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Termo de Responsabilidade</title>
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
            width: 2cm; /* Espaço horizontal aumentado para o logo */
        }
        .logo {
            max-width: 100%;
            max-height: 2cm; /* Altura máxima do logo aumentada */
        }
		   .header-rectangle {
            background-color: #ffc000; /* Cor amarela/dourada */
			padding: 5.8px;
            width: 14cm;
            height: 1.1cm;
            float: right; /* Alinha o retângulo à direita */
        }
        .header-line {
            background-color: #196e9a; /* Cor azul */
			height: 0.1cm;
            clear: left; /* Garante que a linha fique abaixo dos elementos flutuantes */
        }
        footer {
            position: fixed;
            bottom: -2.5cm; /* Puxa o footer para a margem inferior */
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
    </style>
</head>

<body>
    <header>
        <!-- NOVO CONTAINER PARA O LOGO -->
        <div class="logo-container">
            <?php if (!empty($logo_base64)): ?>
			<img src="<?= $logo_base64; ?>" style="width: 96px; height: auto;">
               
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

    <h3>Termo de Responsabilidade pelas Despesas de Tratamento</h3>
    <h4>MSPM HOSPITAL ESPECIALIZADO EIRELI</h4>
    <h4>CNPJ Nº 11.195.440/0001-68</h4>
    <p class="qualificacao">
        <strong>DEVEDOR(A) e PRINCIPAL PAGADOR(A):</strong><?= htmlspecialchars($paciente['nome_familiar_responsavel']); ?>,
        portador(a) do CPF: <?= htmlspecialchars($paciente['cpf_familiar_responsavel']); ?> e RG: <?= htmlspecialchars($paciente['rg_familiar_responsavel']); ?>,
        residente e domiciliado à <?= htmlspecialchars($paciente['endereco_responsavel']); ?>,<?= htmlspecialchars($paciente['numero']); ?>,
		Bairro: <?= htmlspecialchars($paciente['bairro_responsavel']); ?>, <?= htmlspecialchars($paciente['cidade_responsavel']); ?>/<?= htmlspecialchars($paciente['uf_responsavel']); ?>, CEP: <?= htmlspecialchars($paciente['cep_responsavel']); ?>,
        Tel: <?= htmlspecialchars($paciente['tel_familiar_responsavel']); ?>.
    </p>
    <p class="contrato-texto">
        O(a) responsável / devedor(a) acima qualificado(a) declara ao <strong>MSPM HOSPITAL ESPECIALIZADO EIRELI</strong>, pessoa jurídica de direito privado, cadastrada no CNPJ n. 11.195.440/0001-68, com sede na Via Desembargador Luiz Carlos de Araújo, nº 2015, Bairro do Pinhal, Cabreúva – SP, neste ato representada conforme o seu contrato social, doravante <strong>HOSPITAL ESPECIALIZADO</strong>, o que se segue:
    </p>
    <p class="contrato-texto">
        1) Assumo total responsabilidade por todas as despesas decorrentes do tratamento do Sr.(a) <?= htmlspecialchars($paciente['nome_paciente']); ?>, iniciado em <?= htmlspecialchars($dados_contrato['data_internacao_extenso']); ?>, durante todo o período de internação, até a sua saída do hospital especializado, abrangendo eventuais danos causados.
    </p>
    <p class="contrato-texto">
        2) Declaro ciência que as obrigações assumidas no tratamento do paciente, acima qualificado, são meios, jamais de resultados, não se responsabilizando, de maneira nenhuma, por qualquer cura.
    </p>
    <p class="contrato-texto">
        3) Na qualidade de DEVEDOR(A) e PRINCIPAL PAGADOR(A), efetuarei os pagamentos parciais e complementares que vierem a ser exigidos, para efeito da cobertura das despesas, medicamentos, materiais de consumo, exames, diárias e tudo o mais que se fizer necessário ao atendimento do(a) paciente supramencionado(a)
    </p>
    <p class="contrato-texto">
        Parágrafo primeiro. Declaro que no ato da assinatura deste instrumento me foi passado o período mínimo do tratamento do(a) paciente supramencionado(a), bem como o valor da diária deste serviço, conforme o anexo deste instrumento.
    </p>
    <p class="contrato-texto">
        Parágrafo segundo. Declaro ciência que a violação das obrigações por mim assumidas, bem como a retirada ou o abandono do(a) paciente supramencionado(a), antes do período estipulado para o tratamento, gerará multa de 20% (vinte por cento), sobre o total de diárias faltantes para completar o período de tratamento.
    </p>
    <p class="contrato-texto">
        Parágrafo terceiro. Declaro que no ato da assinatura deste instrumento me foi apresentado os exames de admissão do(a) paciente supramencionado(a), no qual anuo e assumo total responsabilidade por todas as despesas deles decorrentes.
    </p>
    <p class="contrato-texto">
        Parágrafo quarto. Declaro ciência que é de minha responsabilidade o fornecimento e custeio dos medicamentos prescritos para o(a) paciente supramencionado(a), bem como o fornecimento de produtos para a higiene pessoal e de outros não relacionadas ao tratamento
    </p>
    <p class="contrato-texto">
        Parágrafo quinto. Poderá a DEVEDOR(A) e PRINCIPAL PAGADOR(A), contratar os serviços de lavanderia oferecidos pela HOSPITAL ESPECIALIZADO, caso em que será lhe repassado os valores e condições da lavanderia.
    </p>
    <p class="contrato-texto">
        Parágrafo sexto. Declaro ciência que durante o período de tratamento, em momento e pelo período indicado pela equipe multidisciplinar da contratada, poderá ser o(a) paciente supramencionado(a) submetido à ressocialização ou reintegração social, fora das dependências do centro de recuperação.
    </p>
    <p class="contrato-texto">
        Parágrafo sétimo. Declaro ciência de que não se inserem nas obrigações do HOSPITAL ESPECIALIZADO resgatar ou remover os acolhidos que venham a abandonar suas dependências, tampouco regatar ou remover os que venham a recair ou que interrompam o tratamento quando da ressocialização ou reintegração social, fora de suas dependências.
    </p>
    <p class="contrato-texto">
        Parágrafo oitavo. Declaro ciência de que não se inserem nas obrigações do HOSPITAL ESPECIALIZADO o acompanhamento do(a) paciente supramencionado(a), em tratamento em atendimento médico ou odontológico de urgência ou não oferecidos pela Contratada fora de suas dependências, devendo o (a) DEVEDOR(A) e PRINCIPAL PAGADOR(A), acompanhá-lo(a) quando solicitado pelo HOSPITAL ESPECIALIZADO. Especialmente no caso de internação em outra instituição de saúde.
    </p>
    <p class="contrato-texto">
        4) Havendo apresentação de GUIA DE INTERNAÇÃO, ou equivalente, emitido por empresa de seguro saúde ou assistência médica, que mantenha contrato com o(a) paciente supramencionado(a), e/ou HOSPITAL ESPECIALIZADO, AUTORIZO desde já o acesso da referida empresa ao prontuário médico do paciente, sendo certo que ficarei não isento dos pagamentos parciais e complementares, permanecendo, assim, em vigor todas as demais cláusulas e obrigações aqui assumidas. Não obstante aqui disposto, no caso de cancelamento ou suspensão da guia de internação, continuarei respondendo por todos os débitos decorrentes da internação
    </p>
    <p class="contrato-texto">
        5) Os médicos e demais profissionais responsáveis pela internação e tratamento do(a) paciente, são aqueles contratados pelo HOSPITAL ESPECIALIZADO, sendo certo que os honorários destes profissionais serão liquidados diretamente por ela. Todavia, tais despesas são vinculadas à conta hospitalar.
    </p>
    <p class="contrato-texto">
        Parágrafo único. Autorizo o médico assistente a dar acesso à ficha de internação do paciente a outros profissionais de saúde, exclusivamente para auxílio no diagnóstico e respectivo tratamento
    </p>
    <p class="contrato-texto">
        6) Obrigo-me, neste ato, a respeitar integralmente o REGULAMENTO INTERNO do HOSPITAL ESPECIALIZADO, que ora recebo, estando ciente e de acordo que o HOSPITAL ESPECIALIZADO não se responsabiliza por objetos e/ou valores de pacientes, responsáveis e acompanhantes.
    </p>
    <p class="contrato-texto">
        7) Fica autorizado o HOSPITAL ESPECIALIZADO, desde já, a emitir faturas, notas fiscais e/ou duplicatas de prestação de serviços, para fins de cobrança.
    </p>
    <p class="contrato-texto">
        8) O não pagamento das despesas devidas acarretará a multa moratória de 2% (dois por cento), além do acréscimo de juros legais de 1% (um por cento) ao mês e correção monetária, de acordo com I IPCA (Índice Nacional de Preços ao Consumidor Amplo), ou na hipótese de sua extinção, qualquer outro, à escolha do HOSPITAL ESPECIALIZADO, que retrate com fidelidade a inflação.
    </p>
    <p class="contrato-texto">
        9) A tabela de preços, que está sujeita a alterações sem prévio aviso, foi colocada, e assim permanecerá, à minha disposição, estando ciente dos preços vigentes nesta data.
    </p>
    <p class="contrato-texto">
        10) Na impossibilidade de estar presente no momento da alta, e tendo em vista ser minha obrigação reconhecer os serviços e despesas havidas, aceito, desde já, como se minha fosse, sem a necessidade de autorização específica futura, a assinatura de acompanhante que se qualificará na ocasião, respondendo por qualquer obrigação por ele (a) confessada.
    </p>
    <p class="contrato-texto">
        11) O presente contrato, firmado em duas vias de igual teor e forma, pelas partes acima qualificadas, constitui título executivo extrajudicial, nos termos do artigo 784, III, do Código de Processo Civil.
    </p>
    <p class="contrato-texto">
        12) Fica eleito o Foro da Comarca de Cabreúva - São Paulo, com expressa renúncia a qualquer outro por mais privilegiado que seja, para dirimir qualquer controvérsia decorrente deste instrumento.Este instrumento realizado livre de qualquer coação, simulação e ou dolo, é firmado em 02(duas) vias de igual teor, para um só efeito, juntamente com as testemunhas abaixo presentes.

    <p style="text-align: right; text-indent: 0; margin-top: 30px;"><?= htmlspecialchars($dados_contrato['local_e_data_extenso']); ?></p>



    <div class="bloco-assinatura">
        ____________________________________________________<br>
        MSPM HOSPITAL ESPECIALIZADO EIRELI<br>
		CNPJ: 11.195.440/0001-68
    </div>

    <div class="bloco-assinatura">
        ____________________________________________________<br>
        <?= htmlspecialchars($paciente['nome_familiar_responsavel']); ?><br>
        DEVEDOR(A) e PRINCIPAL PAGADOR(A)
    </div>

    <div style="margin-top: 45px; text-indent: 0;">
        <p>Testemunhas:</p>
        <div class="assinatura">
            ____________________________________________________<br><br>
            Nome: <?= htmlspecialchars($dados_contrato['nome_testemunha_1']); ?><br>
            RG : <?= htmlspecialchars($dados_contrato['rg_testemunha_1']); ?><br><br>
 

            ____________________________________________________<br><br>
            Nome: <?= htmlspecialchars($dados_contrato['nome_testemunha_2']); ?><br>
            RG : <?= htmlspecialchars($dados_contrato['rg_testemunha_2']); ?>
       </div>      
    </div>
    <div class="quebra-pagina"></div>
    <pl class="contrato-texto">
        <strong>ANEXO I</strong><br><br>
		<strong>Valor do Tratamento:</strong><br><br><br>
		<strong>TEMPO DE TRATAMENTO: <?= htmlspecialchars($dados_contrato['periodo_tratamento']); ?> de Internação.</strong><br>
		<strong><?= nl2br(htmlspecialchars($dados_contrato['anexo_I'])); ?></strong><br><br><br><br>
</pl>
    <p class="contrato-texto">
<strong>•	Lavanderia a parte (terceirizada)</strong><br>
</P>
    <p class="contrato-texto">
<strong>•	Exames (hemograma e toxicológico) obrigatório na admissão;</strong><br>
</P>
    <p class="contrato-texto">
<strong>•	Itens de higiene pessoal e solicitações extras são de responsabilidade dos Contratantes.</strong>
</P>

    <div class="bloco-assinatura">
        ____________________________________________________<br>
        <?= htmlspecialchars($paciente['nome_familiar_responsavel']); ?><br>
        Contratante/Responsável
    </div>
</body>

</html>