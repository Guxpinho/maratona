<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a = intval($_POST['a']);   
    $b = intval($_POST['b']);   
    $c = intval($_POST['c']);   

        $delta = ($b * $b) - (4 * $a * $c);  

        if ($delta < 0) {
            echo "Não possui raízes reais<br>";
        } elseif ($delta == 0) {
            $x1 = (-$b) / (2 * $a);  
            echo "Possui apenas uma raiz real: $x1<br>";
        } else { 
            $x1 = (-$b + sqrt($delta)) / (2 * $a);  
            $x2 = (-$b - sqrt($delta)) / (2 * $a);  
            echo "Possui 2 raízes reais: $x1 e $x2<br>";
        }

        echo "Esse é o valor do delta calculado: $delta<br>";
}

?>
