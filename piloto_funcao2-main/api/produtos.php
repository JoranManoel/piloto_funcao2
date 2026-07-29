<?php

require_once "../config/conexao.php";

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
        ORDER BY nome ASC";

$result = $conn->query($sql);

if (!$result) {
    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao listar produtos."
    ]);

    exit;
}

$produtos = [];

while ($row = $result->fetch_assoc()) {

    $row["id"] = (int)$row["id"];
    $row["estoque"] = (int)$row["estoque"];
    $row["estoque_minimo"] = (int)$row["estoque_minimo"];

    $produtos[] = $row;
}

echo json_encode([
    "sucesso" => true,
    "quantidade" => count($produtos),
    "produtos" => $produtos
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

$conn->close();

?>
