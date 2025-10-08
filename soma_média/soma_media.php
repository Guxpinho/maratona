<?php
$numero = [7, 5, 10, 2];

$soma=0;
$maior = $numero[0];
$menor = $numero[0];
$quantidade = 0;
foreach($numero as $num){
    $soma += $num;
    $quantidade++;
    if($num > $maior){
        $maior = $num;
    }
    if($num < $menor){
        $menor = $num;
    }
}
$media = $soma / $quantidade;
echo "Soma: $soma <br>";
echo "Média: $media <br>";
