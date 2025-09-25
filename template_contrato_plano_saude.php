<?php
// template_contrato_plano_saude.php - Versão com formatação melhorada
$pdf = 1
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
            margin: 2.5cm 2cm 2.5cm 2cm;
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
            max-height: 1cm; /* Altura máxima do logo aumentada */
        }
		   .header-rectangle {
            background-color: #ffc000; /* Cor amarela/dourada */
			padding: 7px;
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
		        /* --- ESTILOS GERAIS PARA O CONTEÚDO --- */
        main {
            text-align: justify;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        td {
            padding: 4px;
            vertical-align: bottom;
            border-bottom: 1px solid #ccc;
        }
        .label {
            font-weight: bold;
            width: 100px;
        }
        .section-title {
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 20px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <header>
        <!-- NOVO CONTAINER PARA O LOGO -->
        <div class="logo-container">
            <?php if (!empty($logo_base64)): ?>
			<img src="<?= $logo_base64; ?>" style="width: 70px; height: 38.5;">
               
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
	     <script type="text/php">
        if (isset($pdf)) {
            $font = $fontMetrics->getFont("Arial", "normal");
            $size = 8;
            $color = array(0.5, 0.5, 0.5); // Cor cinza
            $text = "Página {PAGE_NUM} de {PAGE_COUNT}";
            
            // Calcula a largura do texto para centralizá-lo se necessário
            $width = $fontMetrics->getTextWidth($text, $font, $size);
            
            // Posição do texto (x, y) a partir do canto inferior esquerdo
            // 500 para alinhar à direita, 815 para a posição vertical
            $x = $pdf->get_width() - $width - 70; // Posição à direita
            $y = $pdf->get_height() - 45; // Posição vertical no rodapé
            
            $pdf->page_text($x, $y, $text, $font, $size, $color);
        }
    </script>
    </footer>

    <h3>CONTRATO PRESTAÇÃO SERVIÇO PLANO DE SÁUDE </h3>
    <h4>MSPM HOSPITAL ESPECIALIZADO EIRELI</h4>
    <h4>CNPJ Nº 11.195.440/0001-68</h4>
    <p class="qualificacao">
        <strong>DADOS PACIENTE:</strong><?= htmlspecialchars($paciente['nome_paciente']); ?>,
        portador(a) do CPF: <?= htmlspecialchars($paciente['cpf_paciente']); ?> e RG: <?= htmlspecialchars($paciente['rg_paciente']); ?>,
        residente e domiciliado à <?= htmlspecialchars($paciente['endereco_conjugue']); ?>,<?= htmlspecialchars($paciente['numero']); ?>,
		Bairro: <?= htmlspecialchars($paciente['bairro_conjugue']); ?>, <?= htmlspecialchars($paciente['municipio_conjugue']); ?>/<?= htmlspecialchars($paciente['uf_conjugue']); ?>, CEP: <?= htmlspecialchars($paciente['cep_conjugue']); ?>,
        Tel: <?= htmlspecialchars($paciente['tel_familiar_responsavel']); ?>.
    </p>
	    <p class="qualificacao">
        <strong>RESPONSÁVEL FINANCEIRO/ ACOMPANHANTE:</strong><?= htmlspecialchars($paciente['nome_familiar_responsavel']); ?>,
        portador(a) do CPF: <?= htmlspecialchars($paciente['cpf_familiar_responsavel']); ?> e RG: <?= htmlspecialchars($paciente['rg_familiar_responsavel']); ?>,
        residente e domiciliado à <?= htmlspecialchars($paciente['endereco_responsavel']); ?>,<?= htmlspecialchars($paciente['numero']); ?>,
		Bairro: <?= htmlspecialchars($paciente['bairro_responsavel']); ?>, <?= htmlspecialchars($paciente['cidade_responsavel']); ?>/<?= htmlspecialchars($paciente['uf_responsavel']); ?>, CEP: <?= htmlspecialchars($paciente['cep_responsavel']); ?>,
        Tel: <?= htmlspecialchars($paciente['tel_familiar_responsavel']); ?>.
    </p>
  <h4 class="section-title">Contrato de Prestação de Serviços de Tratamento Terapêutico e Internação</h4>
    <p class="clausula">
        Na qualidade de Responsável Financeiro/Acompanhante qualificado neste ato declaro ser responsável legal pela (o)PACIENTE retro qualificado (a) e através deste termo solicito
        e autorizo a internação voluntária/involuntária do (a) PACIENTE, conforme determinação médica.
        Na qualidade de Responsável Financeiro/Acompanhante ainda, neste ato, declaro ser responsável por seguir as orientações ministrada pelo HOSPITAL RUMO CERTO, no
        tocante a forma de relacionamento com o (a)PACIENTE, constantes no manual de informações desta Instituição que será encaminhada por e-mail, bem como se obriga a informar sobre eventual
        envolvimento do (a) PACIENTE em ocorrência policial de natureza grave com inquérito ou processo criminal ainda em tramite, condenação criminal ou aplicação de medida socioeducativa ainda em
        execução, assumindo desde logo total responsabilidade pelo embaraço ou constrangimento que a omissão desta informação puder acarretar.
    </p>
    <h4 class="section-title">CLÁUSULA PRIMEIRADO OBJETO</h4>
    <p class="clausula">
        1.1. O Presente instrumento de contrato tem como objeto o Tratamento Terapêutico com equipe multidisciplinar especializada visando a recuperação do Paciente
        no que tange sua dependência química, dentre outras comorbidades relacionadas a sua saúde mental,
        em regime de internação, pelo período de 03 (três) meses, prorrogáveis por igual período, se necessário, por indicação da equipe multidisciplinar.
    </p>
	    <div class="quebra-pagina"></div>
    <h4 class="section-title">CLÁUSULA SEGUNDADO TRATAMENTO TERAPÊUTICO</h4>
    <p class="clausula">
        2.1. O Responsável Financeiro/Acompanhante declara total ciência sobre os procedimentos terapêuticos adotados pelo Hospital e Clínicas filiais, bem como ter
        lido o regulamento interno e estar ciente e de pleno acordo, autorizando o Hospital, representado neste ato pelos seus diretores e equipe especializada a procederem no tratamento medicamentoso devido a/ao PACIENTE,
        para tratamento e desintoxicação e também prestar lhe orientação espiritual, de acordo com o que professa o/a PACIENTE com as normas e procedimento Do Hospital.
    </p>
    <h4 class="section-title">CLÁUSULA TERCEIRAAGREGADOS AO PAGAMENTO</h4>
    <p class="clausula">
        3. Comprometo-me a enviar o valor de solicitado pela equipe do Material Básico de Trabalho, bem como envio de cigarros ou depósito equivalente aos maços de cigarros, caso o/a paciente seja fumante, além de valor
        correspondente a custos eventuais com cantina e/ou guloseimas, desde que autorizado por mim na qualidade de responsável.
    </p>
    <h4 class="section-title">CLÁUSULA QUARTA CORREÇÃO DAS MENSALIDADES E AGREGADOS</h4>
    <p class="clausula">
        4. Estou ciente de que não estão inclusos na contribuição do Plano de Saúde o seguinte: cigarros, terapias extras opcionais, tratamento odontológico, translado, Serviço de Lavanderia, Exame Toxicológico, Serviço de Beleza, Corte de Cabelo e Cantina
        4.1. Desde já concordo que os procedimentos fornecidos e administrados sejam cobrados nas devidas datas (de aquisição ou prestação de serviço), mediante solicitação de depósito bancário ou Boleto Bancário nas Datas Abaixo.
    </p>
    <p class="clausula">
        Vencimento Serviço de Lavanderia todo dia:
    </p>
    <h4 class="section-title">CLÁUSULA QUINTA TERMO DE RESPONSABILIDADE</h4>
    <p class="clausula">
        5. Por este ato e através deste termo, declaro-me responsável pelo pagamento de todos os custos e despesas referentes a
        medicamentos não relacionados com o tratamento terapêutico ou coberto pelo plano de saúde, terapias extras,Serviço de Lavanderia,
        Exame Toxicológico. bem como na indenização de quaisquer danos causados pelo(a) PACIENTE às instalações estruturas física (tubulações, paredes,
        vidros, portas maçanetas, armário, chuveiro, portões e cercas, forros, telhas, instalações elétricas e tudo que compreende a estrutura física da Comunidade),
        utensílios e mobiliários (moveis em geral, colchões, travesseiro, pratos, copos, mesa de jogos, toalhas, talheres, quatros e todos os utensílios e mobiliários da Clinica),
        equipamentos (televisores, aparelhos de som, fogão, geladeira e freezers, ferramentas de jardinagem, ferramentas de terapia ocupacional, máquina de cortar grama, bombas,
        matérias de piscina, vídeo cassete e de todos os equipamentos do Hospital e suas Clínicas, bem como perdas e danos causados à outros residentes, à equipe, tanto físico, como
        materiais com referência aos utensílios pessoais (calçados, roupas, livros e pertences em geral),
        de acordo com os valores de reposição e/ou reparo apresentados pela Instituição no prazo de 02 (dois) dias após a cientificação do fato e apresentação da cobrança.
    </p>
	    <div class="quebra-pagina"></div>
    <h4 class="section-title">CLÁUSULA SEXTA DOS SERVIÇOS PRESTADOS</h4>
    <p class="clausula">
        6. Os serviços prestados pelo Hospital e suas Clínicas são: quartos compartilhados, 1 (um) atendimento psicológico semanal,
        (1) um atendimento psiquiátrico semanal/quinzenal/mensal, reuniões/palestras diárias com profissionais especializados na área
        (conforme cronograma pré-estabelecidos pela Coordenação de Psicologia e Coordenador Terapêutico), 05 (cinco) refeições diárias,
        (arrumação do quarto) hotelaria (limpeza em geral). Não estão inclusos no valor da mensalidade: Lavanderia, exames toxicológicos
        e produtos de higiene em geral (desodorante apenas roll-on, escova de dente,
        pasta de dente, sabonete, shampoo, condicionador, barbeadores, escova de cabelo/pente), que ficam sob responsabilidade da família.
    </p>
    <h4 class="section-title">CLÁUSULA SÉTIMA DA PROTEÇÃO DE DADOS</h4>
    <p class="clausula_1">
        7. O CONTRATADO, por si e por seus colaboradores, obriga-se a atuar no presente Contrato em conformidade com a Legislação
        vigente sobre Proteção de Dados Pessoais e as determinações de órgãos reguladores/fiscalizadores sobre a matéria, em especial a Lei Federal nº 13.709/2018, além das demais normas e políticas de proteção de dados.
    </p>
    <P class="clausula_1">7.1. No manuseio dos dados o CONTRATADO deverá:</p>
    <P class="clausula_1">7.1.1. Tratar os dados pessoais a que tiver acesso, em conformidade com estas cláusulas;</p>
    <p> 7.1.2. Manter e utilizar medidas de segurança administrativas, técnicas e físicas apropriadas e suficientes para proteger
        a confidencialidade e integridade de todos os dados pessoais mantidos ou consultados/transmitidos eletronicamente, para garantir a proteção desses dados contra acesso não autorizado, destruição, uso, modificação, divulgação ou perda acidental;
    </p>
    <p class="clausula">
        7.1.3. Acessar os dados dentro de seu escopo e na medida abrangida por sua permissão de acesso (autorização) e que os dados
        pessoais não podem ser lidos, copiados, modificados ou removidos sem autorização expressa e por escrito do (a) CONTRATANTE/RESPONSÁVEL;
    </p>
    <p class="clausula">
        7.1.4. Garantir, por si próprio ou quaisquer de seus colaboradores, a confidencialidade dos dados processados e a manter quaisquer
        Dados Pessoais estritamente confidenciais e de não os utilizar para outros fins, com exceção da prestação de serviços à (o) CONTRATANTE/RESPONSÁVEL;
    </p>
    <p class="clausula">
        7.2. Os dados pessoais não poderão ser revelados a terceiros, com exceção da prévia autorização por escrito da/o CONTRATANTE/RESPONSÁVEL,
        quer direta ou indiretamente, seja mediante a distribuição de cópias,
        resumos, compilações, extratos, análises, estudos ou outros meios que contenham ou de outra forma reflitam referidas Informações.
    </p>
	    <div class="quebra-pagina"></div>
    <p class="clausula">
        7.3. Caso o CONTRATADO seja obrigada a cumprir determinação legal/judicial e a fornecer dados pessoais a uma autoridade pública, deverá informar
        previamente a/o CONTRATANTE/RESPONSÁVEL para que esta/e tome as medidas que julgar e entender cabíveis e necessárias.
    </p>
    <p class="clausula">
        7.4. O/A CONTRATANTE/RESPONSÁVEL autoriza de livre e irrestrito consentimento ao tratamento de seus dados pelo CONTRATADO para fins de prestação
        de serviços hospitalares, nos termos das aludidas cláusulas e em conformidade com a Lei Federal nº 13.709/2018.
    </p>
    <h4 class="section-title">CLÁUSULA OITAVA DA RESPONSABILIDADE QUANTO AOS OBJETOS SOB A GUARDA E VIGILÂNCIA DO PACIENTE</h4>
    <p class="clausula">
        8. Em se tratando de pacientes internados para o tratamento do quadro de alcoolismo ou quaisquer outras dependências em substâncias químicas e entorpecentes,
        a responsabilidade dos objetos deixados sob sua guarda é do mesmo, não se
        responsabilizando nem o Hospital Rumo Certo, tampouco suas Clínicas, quanto ao extravio ou dano causado a quaisquer objetos que sejam.
    </p>
    <h4 class="section-title">CLÁUSULA OITAVA DA RESPONSABILIDADE QUANTO AOS OBJETOS SOB A GUARDA E VIGILÂNCIA DO PACIENTE</h4>
    <p class="clausula">
        8. Em se tratando de pacientes internados para o tratamento do quadro de alcoolismo ou quaisquer outras dependências em substâncias químicas e entorpecentes,
        a responsabilidade dos objetos deixados sob sua guarda é do mesmo, não se
        responsabilizando nem o Hospital Rumo Certo, tampouco suas Clínicas, quanto ao extravio ou dano causado a quaisquer objetos que sejam.
    </p>
    <h4 class="section-title">CLÁUSULA NONA DA RESPONSABILIDADE AO PAGAMENTO DE 50% DO VALOR DA MENSALIDADE APÓS O TRIGÉSIMO DIA DE INTERNAÇÃO NO CASO DE COOPARTICIPAÇÃO NO PLANO DE SAÚDE</h4>
    <p class="clausula">
        9. Na qualidade de responsável pela internação do (a) paciente, estou ciente e me responsabilizo pelo pagamento das despesas que não tem cobertura pelo plano de saúde.
    </p>
    <h4 class="section-title">CLÁUSULA DÉCIMA DO FORO</h4>
    <p class="clausula">
        10. Para dirimir quaisquer controvérsias oriundas do presente contrato, as partes elegem o Foro da Comarca de CABREUVA – SP, renunciando outros por mais privilegiados que sejam.
    </p>
	    <div class="quebra-pagina"></div>
    <p class="clausula">
        E, por estarem assim justo e contratados, assinam as partes o presente instrumento em 02 (duas) vias de igual valor, teor e forma na presença de 02 (duas) testemunhas que também assinam o
        contrato, que será encaminhado ao Cartório, para registro e arquivamento para que produza seus efeitos legais.
    </p>
    <div style="margin-top: 45px; text-indent: 0;">
        <p>REPRESENTANTE LEGAL</p>
        <div class="assinatura">
            Assinatura:_________________________________________<br><br>
            Nome: ______________________________________________<br><br>
            RG : _______________________________________________<br><br>
        </div>
        <p>RESPONSAVEL FINANCEIRO</p>
        <div class="assinatura">
            Assinatura:_________________________________________<br><br>
            Nome: ______________________________________________<br><br>
            RG : _______________________________________________<br><br>
        </div>
    </div>
</body>

</html>