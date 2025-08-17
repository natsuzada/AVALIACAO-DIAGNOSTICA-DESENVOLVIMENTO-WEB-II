<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AVALIAÇÃO DIAGNOSTICA - Desenvolvimento Web II</title>
</head>


<?php

                                    //!-- QUESTÃO 1 --!

        echo "<strong>Questão 1<br><br></strong>";

        $temperatura1 = 12;
        $temperatura2 = 18;
        $temperatura3 = 25;
        $temperatura4 = 32;
        $temperatura5 = 28;

        $temperaturas = [$temperatura1, $temperatura2, $temperatura3, $temperatura4, $temperatura5];
        $soma = 0;

        foreach ($temperaturas as $temp => $temperatura) {
            echo "<strong>Temperatura " . ($temp + 1) . ": $temperatura °C - ";
            if ($temperatura > 30) {
                echo "Alerta: temperatura alta!<br>";
            } elseif ($temperatura < 15) {
                echo "Alerta: temperatura baixa!<br>";
            } else {
                echo "Temperatura normal.<br></strong>";
            }
            $soma += $temperatura;
        }

        $media = $soma / count($temperaturas);
        echo "<br><strong>Média das temperaturas: " . number_format($media, 2, ',', '.') . " °C</strong>";


                                      //!-- QUESTÃO 2 --!

        echo "<br><br><br><strong>Questão 2<br><br></strong>";

        $num = 5;

        echo "<strong>Tabuada do número: $num </strong><br><br>";

        for ($i=1; $i <= 10; $i++) { 
            $resultado = $num * $i;
                echo "<strong> $num x $i = $resultado - ";

         if ($resultado % 2 == 0) {
                echo "Par<br>";
            } else {
                echo "Impar<br></strong>";
            }
        }

                                    //!-- QUESTÃO 3 --!


        echo "<br><br><strong>Questão 3<br><br></strong>";

        $a = 15.00;
        $b = 29.99;
        $c = 51.65;
        $d = 76.89;
        $e = 100.00;

        $totalprodutos = $a + $b + $c + $d + $e;
        
        if ($totalprodutos > 200) {
                $desconto = $totalprodutos * 0.10;
                $descontoaplicado = $totalprodutos - $desconto;
                echo "<strong>Valor total dos produtos: R$ $totalprodutos<br>";
                echo "Desconto de 10%: R$ $desconto";
                echo "<br>Valor da compra com desconto aplicado: R$ $descontoaplicado";
            } else {
                echo "Valor total da compra: R$ $totalprodutos<br></strong>";
            }


                                    //!-- QUESTÃO 4 --!


        echo "<br><br><br><strong>Questão 4<br><br></strong>";

        $id1 = 68;
        $id2 = 4;
        $id3 = 17;
        $id4 = 55;
        $id5 = 21;

        $crianca = 0;
        $adolescente = 0;
        $adulto = 0;
        $idoso = 0;

        $idades = [$id1, $id2, $id3, $id4, $id5];
        
         echo "<strong>Classificação das idades: <br> ";
        foreach ($idades as $idade) {
            echo "<br>Idade: $idade anos - ";
        if ($idade < 13) {
                echo "Criança";
                $crianca++;
            } elseif ($idade >= 13 && $idade <= 19) {
                echo "Adolescente";
                $adolescente++;
            } elseif ($idade >= 20 && $idade <= 59) {
                echo "Adulto";
                $adulto++;
            } else {
                echo "Idoso";
                $idoso++;
            }
        }

        echo "<br><br>Quantidade de cada pessoa em sua categoria: ";
        echo "<br><br>Criança(s): $crianca<br>";
        echo "Adolescente(s): $adolescente<br>";
        echo "Adulto(s): $adulto<br>";
        echo "Idoso(s): $idoso<br></strong>";

?>
