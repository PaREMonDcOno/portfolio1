<?php
$hostname = 'localhost';  // Endereço do servidor
$database = 'to_do';  // Nome do banco de dados
$username = 'root';  // Usuário do MySQL (geralmente é 'root' no ambiente local)
$password = '12345678';  // Senha do MySQL (geralmente está vazio no ambiente local)

try {
    // Conexão com o banco de dados MySQL usando PDO
    $pdo = new PDO("mysql:host=$hostname;dbname=$database", $username, $password); 
    
    // Definir o modo de erro para exceção
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    
} catch (PDOException $e) {
    // Exibe a mensagem de erro, caso haja
    echo "ERRO: " . $e->getMessage();
}
?>
