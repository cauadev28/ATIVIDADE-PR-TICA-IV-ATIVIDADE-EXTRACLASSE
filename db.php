<?php
// conexão com o banco
require_once __DIR__ . '/config.php';

try {
    // tentei usar mysqli mas PDO é melhor pra prepared statements
    // vi isso num tutorial e mudei tudo pra PDO
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // mostra erros
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // retorna array associativo
        // não sei se precisa de mais alguma coisa aqui mas funcionou assim
    ]);
} catch (PDOException $e) {
    // se der erro na conexão, mostra e para tudo
    // TODO: talvez melhorar essa mensagem de erro depois
    die("Erro na conexão: " . $e->getMessage());
}
