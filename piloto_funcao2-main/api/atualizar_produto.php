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
$nome = trim($dados["nome"] ?? "");
$descricao = trim($dados["descricao"] ?? "");
$unidade = strtoupper(trim($dados["unidade"] ?? ""));
$estoque = intval($dados["estoque"] ?? 0);
$estoque_minimo = intval($dados["estoque_minimo"] ?? 0);

if ($id <= 0) {

    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "ID inválido."
    ]);

    exit;
}

if (empty($nome) || empty($unidade)) {

    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Nome e unidade são obrigatórios."
    ]);

    exit;
}

if ($estoque < 0 || $estoque_minimo < 0) {

    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Os valores de estoque não podem ser negativos."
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

    exit;
}

$stmt->close();

// Verifica nome duplicado
$sql = "SELECT id FROM produtos WHERE nome = ? AND id <> ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $nome, $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    http_response_code(409);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Já existe outro produto com esse nome."
    ]);

    exit;
}

$stmt->close();

// Atualiza produto
$sql = "UPDATE produtos
SET
    nome = ?,
    descricao = ?,
    unidade = ?,
    estoque = ?,
    estoque_minimo = ?
WHERE id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sssiii",
    $nome,
    $descricao,
    $unidade,
    $estoque,
    $estoque_minimo,
    $id
);

if ($stmt->execute()) {

    echo json_encode([
        "sucesso" => true,
        "mensagem" => "Produto atualizado com sucesso."
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} else {

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao atualizar produto."
    ]);
}

$stmt->close();
$conn->close();

?>