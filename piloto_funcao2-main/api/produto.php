<?php

require_once "../config/conexao.php";

if (!isset($_GET["id"])) {

    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Informe o ID do produto."
    ]);

    exit;
}

$id = intval($_GET["id"]);

if ($id <= 0) {

    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "ID inválido."
    ]);

    exit;
}

$sql = "SELECT
            id,
            nome,
            descricao,
            unidade,
            estoque,
            estoque_minimo,
            criado_em,
            atualizado_em
        FROM produtos
        WHERE id = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao preparar consulta."
    ]);

    exit;
}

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

$produto = $result->fetch_assoc();

$produto["id"] = (int)$produto["id"];
$produto["estoque"] = (int)$produto["estoque"];
$produto["estoque_minimo"] = (int)$produto["estoque_minimo"];

echo json_encode([
    "sucesso" => true,
    "produto" => $produto
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

$stmt->close();
$conn->close();

?>
