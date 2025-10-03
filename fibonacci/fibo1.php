<?php
    if($_SERVER["REQUEST_METHOD"] == "POST"){
    $numero = intval($_POST['numero']);
    $calculo = 0;

    for($i = 1; $i <= $numero; $i++) {
    $calculo += $i;
    }
    if($numero <=10) {
        echo "a sequencia é: $calculo";
    }
}
?>