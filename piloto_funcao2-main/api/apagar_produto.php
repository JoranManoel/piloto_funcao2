<?php

require_once "../config/conexao.php";

$dados = json_decode(file_get_contents("php://input"), true);

if (!$dados) {

    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "JSON inválido."
    ]);

    exit;
}

$id = intval($dados["id"] ?? 0);

if ($id <= 0) {

    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "ID inválido."
    ]);

    exit;
}

// Verifica se o produto existe
$sql = "SELECT id FROM produtos WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {

    http_response_code(404);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Produto não encontrado."
    ]);

    $stmt->close();
    $conn->close();
    exit;
}

$stmt->close();

// Exclui o produto
$sql = "DELETE FROM produtos WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    echo json_encode([
        "sucesso" => true,
        "mensagem" => "Produto removido com sucesso."
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} else {

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao remover produto."
    ]);
}

$stmt->close();
$conn->close();

?>
