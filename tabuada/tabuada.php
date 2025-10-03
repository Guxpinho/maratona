<?php
    if($_SERVER["REQUEST_METHOD"] == "POST"){
    $numero = intval($_POST["numero"]);
    echo "tabuada do $numero";

    for($i = 1; $i <= 10; $i++) {
        $resultado = $numero * $i;
        echo"<li>$numero * $i = $resultado</li>";

    }
    echo"</ul>";
}
?>