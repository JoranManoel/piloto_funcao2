<?php
header('Content-Type: application/json');
include "../config/conexao.php";

$id = intval($_GET['id'] ?? 0);
$dados = json_decode(file_get_contents("php://input"));

if ($id > 0 && !empty($dados)) {
    $nome = $conn->real_escape_string($dados->nome ?? "");
    $categoria = $conn->real_escape_string($dados->categoria ?? "");

    $sql = "UPDATE produtos SET nome='$nome', categoria='$categoria' WHERE id=$id";
    $result = $conn->query($sql);

    if ($result) {
        echo json_encode(["mensagem" => "Produto atualizado com sucesso"]);
    } else {
        http_response_code(500);
        echo json_encode(["mensagem" => "Erro ao atualizar produto"]);
    }
} else {
    http_response_code(400);
    echo json_encode(["mensagem" => "Dados inválidos ou ID não informado"]);
}
?>