<?php

/**
 * Converte um número para sua representação por extenso em português.
 * Suporta números inteiros e valores monetários (reais e centavos).
 *
 * @param float|int $valor O número a ser convertido.
 * @param bool $mostrar_reais Se true, adiciona "real" ou "reais".
 * @param bool $mostrar_centavos Se true, converte também a parte decimal como centavos.
 * @return string O número por extenso.
 */
function numeroParaExtenso($valor = 0, $mostrar_reais = true, $mostrar_centavos = true)
{
    // Dicionários de palavras
    $singular = ["real", "centavo", "mil", "milhão", "bilhão", "trilhão", "quatrilhão"];
    $plural = ["reais", "centavos", "mil", "milhões", "bilhões", "trilhões", "quatrilhões"];
    $c = ["", "cem", "duzentos", "trezentos", "quatrocentos", "quinhentos", "seiscentos", "setecentos", "oitocentos", "novecentos"];
    $d = ["", "dez", "vinte", "trinta", "quarenta", "cinquenta", "sessenta", "setenta", "oitenta", "noventa"];
    $d10 = ["dez", "onze", "doze", "treze", "quatorze", "quinze", "dezesseis", "dezessete", "dezoito", "dezenove"];
    $u = ["", "um", "dois", "três", "quatro", "cinco", "seis", "sete", "oito", "nove"];

    if ($valor == 0) {
        return "zero";
    }

    // CORREÇÃO AQUI: O quarto parâmetro (separador de milhar) foi removido (definido como string vazia).
    $valor = number_format($valor, 2, '.', '');
    
    // Separa a parte inteira da parte decimal
    $partes = explode('.', $valor);
    $inteiro = $partes[0];
    $centavos = $partes[1];
    
    $resultado = "";
    
    // --- Processa a parte inteira ---
    if ($inteiro > 0) {
        $grupos = array_reverse(str_split(str_pad($inteiro, ceil(strlen($inteiro) / 3) * 3, '0', STR_PAD_LEFT), 3));
        
        $texto_grupos = [];
        $usou_mil = false;
        foreach ($grupos as $i => $grupo) {
            if ((int)$grupo === 0) continue;

            $centena = (int)$grupo[0];
            $dezena = (int)$grupo[1];
            $unidade = (int)$grupo[2];
            
            $texto_grupo = "";

            if ($centena > 0) {
                $texto_grupo .= ($centena == 1 && ($dezena > 0 || $unidade > 0)) ? "cento" : $c[$centena];
                if ($dezena > 0 || $unidade > 0) $texto_grupo .= " e ";
            }

            if ($dezena > 0) {
                if ($dezena == 1) {
                    $texto_grupo .= $d10[$unidade];
                } else {
                    $texto_grupo .= $d[$dezena];
                    if ($unidade > 0) $texto_grupo .= " e " . $u[$unidade];
                }
            } else if ($unidade > 0) {
                $texto_grupo .= $u[$unidade];
            }

            if ($i > 0) {
                $escala_idx = $i + 1;
                if ((int)$grupo === 1 && $escala_idx > 1) {
                    $texto_grupo .= " " . $singular[$escala_idx];
                } else {
                    if ($i == 1 && (int)$grupo > 1) { // Lógica para "mil"
                        $usou_mil = true;
                    }
                    $texto_grupo .= " " . $plural[$escala_idx];
                }
            }
            $texto_grupos[] = $texto_grupo;
        }
        
        $resultado = implode(($usou_mil && count($texto_grupos) > 1) ? ' ' : ' e ', array_reverse($texto_grupos));
        $resultado = str_replace(' e mil', ' mil', $resultado);
    }

    // Adiciona "real" ou "reais"
    if ($mostrar_reais && $inteiro > 0) {
        $resultado .= " " . ($inteiro == 1 ? $singular[0] : $plural[0]);
    }

    // --- Processa os centavos ---
    if ($mostrar_centavos && (int)$centavos > 0) {
        $extenso_centavos = numeroParaExtenso((int)$centavos, false, false);
        
        if ($resultado != "") {
            $resultado .= " e ";
        }
        
        $resultado .= $extenso_centavos . " " . ((int)$centavos == 1 ? $singular[1] : $plural[1]);
    }

    return trim($resultado);
}

// --- EXEMPLO DE USO ---
echo "R$ 2500,00 = " . numeroParaExtenso(2500) . "<br>"; // Agora deve retornar "dois mil e quinhentos reais"
echo "R$ 1.250,75 = " . numeroParaExtenso(1250.75) . "<br>";
echo "R$ 1.001.100,00 = " . numeroParaExtenso(1001100) . "<br>"; // Teste para "um milhão, mil e cem reais"

?>
