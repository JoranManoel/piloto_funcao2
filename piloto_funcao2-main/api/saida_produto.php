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

$produto_id = intval($dados["produto_id"] ?? 0);
$quantidade = intval($dados["quantidade"] ?? 0);
$observacao = trim($dados["observacao"] ?? "");
$usuario_id = intval($dados["usuario_id"] ?? 1);

if ($produto_id <= 0 || $quantidade <= 0) {

    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Produto e quantidade são obrigatórios."
    ]);

    exit;
}

$conn->begin_transaction();

try {

    // Busca o produto
    $sql = "SELECT estoque
            FROM produtos
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $produto_id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        throw new Exception("Produto não encontrado.");
    }

    $produto = $result->fetch_assoc();

    if ($produto["estoque"] < $quantidade) {
        throw new Exception("Estoque insuficiente.");
    }

    $novoEstoque = $produto["estoque"] - $quantidade;

    $stmt->close();

    // Atualiza estoque
    $sql = "UPDATE produtos
            SET estoque = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $novoEstoque, $produto_id);

    if (!$stmt->execute()) {
        throw new Exception("Erro ao atualizar estoque.");
    }

    $stmt->close();

    // Registra movimentação
    $sql = "INSERT INTO movimentacoes
            (produto_id, tipo, quantidade, observacao, usuario_id)
            VALUES (?, 'SAIDA', ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "iisi",
        $produto_id,
        $quantidade,
        $observacao,
        $usuario_id
    );

    if (!$stmt->execute()) {
        throw new Exception("Erro ao registrar movimentação.");
    }

    $conn->commit();

    echo json_encode([
        "sucesso" => true,
        "mensagem" => "Saída registrada com sucesso.",
        "estoque_atual" => $novoEstoque
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} catch (Exception $e) {

    $conn->rollback();

    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => $e->getMessage()
    ]);
}

if (isset($stmt)) {
    $stmt->close();
}

$conn->close();
?>
