<?php

 header("Content-Type: application/json; charset=UTF-8");

 $conn = new mysqli(
    "localhost",
    "root",
    "",
    "almoxarifado",
    3307
);

 if ($conn->connect_error) {
    http_response_code(500);

    echo json_encode([
        "erro" => true,
        "mensagem" => "Erro de conexão com o banco de dados."
    ]);

    exit;
}

?>