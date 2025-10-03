<?php
    $n = $_POST['n'];
    echo decbin($n);
?>

<form action="post">
    <p>| conversãode binarío</p>
    Digite um Número: <br>
    <input type="text" name="n">
    <input type="submit" value="Converter em binario">
</form>