<?php
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "almoxarifado",
    "3307"

    
);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["mensagem" => "Erro de conexão: " . $conn->connect_error]);
    exit;
}

header("Content-Type: application/json");
?>
