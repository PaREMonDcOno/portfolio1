<?php
    $servidor="localhost";
    $usuario="root";
    $senha="12345678";
    $banco= "to_do";
    $cmd= new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);
?>


