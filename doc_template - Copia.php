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
            margin-bottom: 2px; /* Pequeno espaço entre a linha e o retângulo */
        }   /* Garante que o conteúdo principal não fique por baixo do header */

    </style>
</head>
<body>

    <!-- ====================================================== -->
    <!-- CABEÇALHO: Será repetido em todas as páginas -->
    <!-- ====================================================== -->

    <!-- ====================================================== -->
    <!-- RODAPÉ: Será repetido em todas as páginas -->
    <!-- ====================================================== -->
    <footer>
        <div class="footer-line"></div>
        <div class="footer-rectangle">

        </div>
    </footer>

    <!-- ====================================================== -->
    <!-- CONTEÚDO PRINCIPAL: Adicione o seu conteúdo aqui -->
    <!-- ====================================================== -->


</body>
</html>