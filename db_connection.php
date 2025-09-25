<?php
// conexao_db.php

$host = 'localhost';
$dbname = 'hrc_db'; // Mude para o nome do seu banco de dados
$username = 'root';       // Mude para o seu usuário do banco de dados (ex: root)
$password = 'x29790717Y@';         // Mude para sua senha do banco de dados (ex: vazio para XAMPP/WAMP root)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Configura o PDO para lançar exceções em caso de erros
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Define o modo de busca padrão para objetos, útil para dados estruturados
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

    // Opcional: define o fuso horário para o PHP e o MySQL
    date_default_timezone_set('America/Sao_Paulo');
    $pdo->exec("SET time_zone = '-03:00'"); // Ajuste para o seu fuso horário se for diferente

} catch (PDOException $e) {
    // Em ambiente de produção, logue o erro em vez de exibi-lo diretamente
    // error_log('Erro de conexão PDO: ' . $e->getMessage());
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}
?>