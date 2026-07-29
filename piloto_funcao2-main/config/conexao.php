<?php

header("Content-Type: application/json; charset=UTF-8");

$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "almoxarifado";
$porta = 3307;

$conn = new mysqli($host, $usuario, $senha, $banco, $porta);

if ($conn->connect_errno) {
    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao conectar ao banco de dados."
    ]);

    exit;
}

$conn->set_charset("utf8mb4");