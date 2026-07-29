<?php
include "../config/conexao.php";

header("Content-Type: application/json");

$dados = json_decode(file_get_contents("php://input"));

$produto_id = intval($dados->produto_id ?? 0);
$quantidade = intval($dados->quantidade ?? 0);
$usuario_id = intval($dados->usuario_id ?? 0);

// Validação dos dados
if ($produto_id <= 0 || $quantidade <= 0 || $usuario_id <= 0) {
    echo json_encode(["status" => false, "mensagem" => "Dados inválidos"]);
    exit;
}

// Consulta o estoque atual
$stmt = $conn->prepare("SELECT quantidade FROM produtos WHERE id = ?");
$stmt->bind_param("i", $produto_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo json_encode(["status" => false, "mensagem" => "Produto não encontrado"]);
    exit;
}

$produto = $result->fetch_assoc();

// Verifica saldo em estoque
if ($produto["quantidade"] < $quantidade) {
    echo json_encode([
        "status" => false,
        "mensagem" => "Estoque insuficiente para realizar a saída."
    ]);
    exit;
}

// Inicia transação
$conn->begin_transaction();

try {

    // Atualiza estoque
    $stmt = $conn->prepare("UPDATE produtos SET quantidade = quantidade - ? WHERE id = ?");
    $stmt->bind_param("ii", $quantidade, $produto_id);
    $stmt->execute();

    // Registra movimentação
    $stmt = $conn->prepare("
        INSERT INTO movimentacoes (produto_id, tipo, quantidade, usuario_id)
        VALUES (?, 'saida', ?, ?)
    ");
    $stmt->bind_param("iii", $produto_id, $quantidade, $usuario_id);
    $stmt->execute();

    $conn->commit();

    echo json_encode([
        "status" => true,
        "mensagem" => "Saída registrada com sucesso."
    ]);

} catch (Exception $e) {

    $conn->rollback();

    echo json_encode([
        "status" => false,
        "mensagem" => "Erro ao registrar saída."
    ]);
}
?>