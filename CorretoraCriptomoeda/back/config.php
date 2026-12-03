
<?php

$host = "localhost";
$db = "corretora_cripto";
$user = "root";
$pass = "";

try {
    $con = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass
    );

    $con->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    die(json_encode([
        "erro" => "Erro na conexão com o banco de dados"
    ]));
}
