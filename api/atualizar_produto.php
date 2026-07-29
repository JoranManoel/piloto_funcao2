<?php
include "../config/conexao.php";

$id = intval($_GET['id'] ?? 0);
$dados = json_decode(file_get_contents("php://input"));

$nome = $conn->real_escape_string($dados->nome ?? "");
$categoria = $conn->real_escape_string($dados->categoria ?? "");

$sql = "UPDATE produtos SET nome='$nome', categoria='$categoria' WHERE id=$id";
$result = $conn->query($sql);

if ($result) {
    echo json_encode(["mensagem" => "Produto atualizado com sucesso"]);
} else {
    echo json_encode(["mensagem" => "Erro ao atualizar produto"]);
}
?>
