<?php
$hostname = 'localhost';
$database = 'to_do';  // Corrigido
$username = 'postgres';
$password = '12345678';

try {
    // Corrigido o nome da variável
    $pdo = new PDO("pgsql:host=$hostname;dbname=$database", $username, $password); 
    // Definindo o modo de erro para exceção
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Conexão bem-sucedida!";
} catch (PDOException $e) {
    echo "ERRO: " . $e->getMessage();
}
?>
