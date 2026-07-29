<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "almoxarifado, 3307";

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die(json_encode(["erro" => "Falha na conexão: " . $conn->connect_error]));
}
?>