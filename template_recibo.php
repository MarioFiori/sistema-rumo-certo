<?php // template_recibo.php 
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Recibo</title>
    <style>
	        @page {
            /* Margens: superior, direita, inferior, esquerda */
            margin: 2.9cm 1.5cm 2.5cm 2cm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 12pt;
            line-height: 1.6;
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
			padding: 7.5px;
            width: 14cm;
            height: 1.0cm;
            float: right; /* Alinha o retângulo à direita */
        }
        .header-line {
            background-color: #196e9a; /* Cor azul */
			height: 0.1cm;
            clear: left; /* Garante que a linha fique abaixo dos elementos flutuantes */
        }

        .container {
            border: 2px solid #000;
            padding: 25px;
            margin: 20px;
        }

        h1 {
            text-align: center;
            text-transform: uppercase;
            margin-bottom: 40px;
        }

        p {
            text-align: justify;
            text-indent: 50px;
        }

        .valor {
            font-size: 15pt;
            font-weight: bold;
            text-align: center;
            border: 1px solid #ccc;
            padding: 10px;
            background-color: #f9f9f9;
            margin: 30px 0;
        }

        .data {
            text-align: right;
            margin-top: 50px;
        }

        .assinatura {
            margin-top: 80px;
            text-align: center;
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
            width: 17cm;
            height: 1.1cm;
            padding: 4px 8px;
            box-sizing: border-box;
            line-height: 1.3;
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
    <div class="container">
        <h1>Recibo</h1>
        <div class="valor">R$ <?= htmlspecialchars(number_format($recibo_data['valor'], 2, ',', '.')); ?></div>
        <p>
            Pelo presente, nós do grupo <strong>Rumo Certo</strong>, inscrito no CNPJ sob nº 11.195.440/0001-68, declaramos que recebemos na data de hoje,
            o valor de <strong><?= htmlspecialchars($recibo_data['valor_extenso']); ?></strong>,
            por meio de <strong><?= htmlspecialchars($recibo_data['forma_pagamento']); ?></strong>, de <strong><?= htmlspecialchars($recibo_data['destinatario_nome']); ?></strong>,
            inscrito(a) no CPF sob nº <strong><?= htmlspecialchars($recibo_data['destinatario_cpf']); ?></strong>,
            referente a <strong><?= htmlspecialchars($recibo_data['referente_a']); ?></strong>.
        </p>
        <p class="data">
            Cabreúva, <?= strftime('%d de %B de %Y'); ?>.
        </p>
        <div class="assinatura">
            ________________________________________<br>
            <strong>MSPM Hospital Especializado Eireli</strong><br>
            <small>CNPJ: 11.195.440/0001-68</small>
        </div>
    </div>
</body>

</html>