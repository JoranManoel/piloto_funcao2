<?php
include "../config/conexao.php";

$dados = json_decode(file_get_contents("php://input"));

$nome = $conn->real_escape_string($dados->nome ?? "");
$categoria = $conn->real_escape_string($dados->categoria ?? "");
$quantidade = intval($dados->quantidade ?? 0);

$sql = "INSERT INTO produtos (nome, categoria, quantidade) VALUES ('$nome', '$categoria', $quantidade)";
$result = $conn->query($sql);

if ($result) {
    echo json_encode(["mensagem" => "Produto cadastrado feito com sucesso"]);
} else {
    echo json_encode(["mensagem" => "Erro ao cadastrar produto tente novamente"]);
}
?>
