<?php

require_once "../config/conexao.php";

$sql = "SELECT
            m.id,
            p.nome AS produto,
            m.tipo,
            m.quantidade,
            m.observacao,
            u.nome AS usuario,
            m.data_movimentacao
        FROM movimentacoes m
        INNER JOIN produtos p
            ON p.id = m.produto_id
        LEFT JOIN usuarios u
            ON u.id = m.usuario_id
        ORDER BY m.data_movimentacao DESC";

$result = $conn->query($sql);

if (!$result) {

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao listar movimentações."
    ]);

    exit;
}

$movimentacoes = [];

while ($row = $result->fetch_assoc()) {

    $row["id"] = (int)$row["id"];
    $row["quantidade"] = (int)$row["quantidade"];

    if ($row["usuario"] == null) {
        $row["usuario"] = "Não informado";
    }

    $movimentacoes[] = $row;
}

echo json_encode([
    "sucesso" => true,
    "quantidade" => count($movimentacoes),
    "movimentacoes" => $movimentacoes
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

$conn->close();

?>
