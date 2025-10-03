<?php 
    $numero = intval($_POST["numero"]);
    for ($numero = 2; $numero <= 50; $numero++) {
        $primo = true;
        for ($i = 2; $i <= sqrt($numero); $i++) {
            if ($numero % $i == 0) {
                $primo = false;
                break;
            }
        }
        if ($primo) echo "$numero <br>";
    }
