<?php
$vetor = [4, 8, 15, 16, 23, 43];
$busca = 15;
$achou = false;
foreach ($vetor as $i => $valor) {
    if ($valor == $busca) {
        echo "Numero encontrado na posição $i";
        $achou =true;
        break;
    }
}
if (!$achou) echo "Numero não encontrado";
?>