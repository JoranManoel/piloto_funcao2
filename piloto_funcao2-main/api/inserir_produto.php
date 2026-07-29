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

$nome = trim($dados["nome"] ?? "");
$descricao = trim($dados["descricao"] ?? "");
$unidade = strtoupper(trim($dados["unidade"] ?? ""));
$estoque = intval($dados["estoque"] ?? 0);
$estoque_minimo = intval($dados["estoque_minimo"] ?? 0);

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

// Verifica se já existe um produto com o mesmo nome
$sql = "SELECT id FROM produtos WHERE nome = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $nome);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    http_response_code(409);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Já existe um produto com esse nome."
    ]);

    $stmt->close();
    $conn->close();
    exit;
}

$stmt->close();

// Insere o produto
$sql = "INSERT INTO produtos
(nome, descricao, unidade, estoque, estoque_minimo)
VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sssii",
    $nome,
    $descricao,
    $unidade,
    $estoque,
    $estoque_minimo
);

if ($stmt->execute()) {

    echo json_encode([
        "sucesso" => true,
        "mensagem" => "Produto cadastrado com sucesso.",
        "id" => $conn->insert_id
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} else {

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao cadastrar produto."
    ]);
}

$stmt->close();
$conn->close();

?>
