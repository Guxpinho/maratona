<?php
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $numero = intval($_POST['numero']);
        echo "$numero";
        echo "";
        $fatorial = 1;
    for($i = 1; $i <= $numero; $i++) {
    $fatorial *= $i;
    }
    echo"<h2>Esse e seu codigo do numero fatorial: $fatorial</h2>";
}

?>