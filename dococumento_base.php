<?php
// doc_template.php
// Este é o nosso "molde" base para documentos PDF.
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Documento Padrão</title>
    <style>
        /* Define as margens da página para dar espaço ao header e footer */
        @page {
            /* Margens: superior, direita, inferior, esquerda */
            margin: 1.2cm 1.5cm 2.5cm 1.5cm;
        }

        /* Estilos do Cabeçalho */
        header {
            position: fixed;
            top: -1.2cm; /* Puxa o header para a margem superior */
            left: 0;
            right: 0;
            height: 1.2cm; /* Altura total do espaço do header */
        }
        .header-rectangle {
            background-color: #ffc000; /* Cor amarela/dourada */
            width: 14cm;
            height: 1.1cm;
            float: right; /* Alinha o retângulo à direita */
        }
        .header-line {
            background-color: #196e9a; /* Cor azul */
            width: 100%;
            height: 0.1cm;
            clear: both; /* Garante que a linha fique abaixo do retângulo */
        }

        /* Estilos do Rodapé */
        footer {
            position: fixed;
            bottom: -2.5cm; /* Puxa o footer para a margem inferior */
            left: 0;
            right: 0;
            height: 2.5cm; /* Altura total do espaço do footer */
            font-family: Arial, sans-serif;
            font-size: 8pt;
            color: #333;
        }
        .footer-line {
            background-color: #196e9a; /* Cor azul */
            width: 100%;
            height: 0.1cm;
            margin-bottom: 2px; /* Pequeno espaço entre a linha e o retângulo */
        }
        .footer-rectangle {
            background-color: #ffc000; /* Cor amarela/dourada */
            width: 18.5cm;
            height: 1.1cm;
            padding: 5px 10px; /* Espaçamento interno para o texto */
            box-sizing: border-box; /* Garante que o padding não aumente o tamanho total */
        }
		 .footer-line {
            background-color: #196e9a; /* Cor azul */
            width: 100%;
            height: 0.1cm;
            margin-bottom: 0px; /* Pequeno espaço entre a linha e o retângulo */
        }
        .footer-text {
            line-height: 1.3;
        }

        /* Garante que o conteúdo principal não fique por baixo do header */
        body {
            padding-top: 0.5cm;
        }
    </style>
</head>
<body>

    <!-- ====================================================== -->
    <!-- CABEÇALHO: Será repetido em todas as páginas -->
    <!-- ====================================================== -->
    <header>
        <div class="header-rectangle"></div>
        <div class="header-line"></div>
    </header>

    <!-- ====================================================== -->
    <!-- RODAPÉ: Será repetido em todas as páginas -->
    <!-- ====================================================== -->
    <footer>
         <div class="footer-rectangle">
			<div class="footer-text">
                MSPM Hospital Especializado Eireli<br>
                Unidade I: Rua Desemb Luiz Carlos de Araújo, 2015, Pinhal, Cabreuva, SP | Telefone: 4529-5384 | CNPJ: 11.195.440/0001-68 | Email: adm@hospitalrumocerto.com.br<br>
                Unidade II:Estrada do Barreiro, 415, Barreiro, Cabreúva, SP | Telefone: 4528-4828 | CNPJ: 11.195.440/0002-49 | Email: adm.fem@hospitalrumocerto.com.br
            </div>
       <div class="footer-line"></div>
        </div>
    </footer>

    <!-- ====================================================== -->
    <!-- CONTEÚDO PRINCIPAL: Adicione o seu conteúdo aqui -->
    <!-- ====================================================== -->
    <main>
         <?php
        // A variável $conteudo_principal será fornecida pelo script que gera o PDF
        if (isset($conteudo_principal)) {
            echo $conteudo_principal;
        }
        ?>
    </main>

</body>
</html>