<?php
header('Content-Type: application/json');
session_start();
include "../config/conexao.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = json_decode(file_get_contents("php://input"));

    $produto_id = intval($dados->produto_id ?? 0);
    $quantidade = intval($dados->quantidade ?? 0);
    $usuario_id = intval($_SESSION['usuario_id'] ?? 1); // ID do usuário logado

    if ($produto_id <= 0 || $quantidade <= 0) {
        http_response_code(400);
        echo json_encode(["erro" => "Dados inválidos para registrar a saída."]);
        exit;
    }

    
    $sql_prod = "SELECT quantidade_estoque FROM produtos WHERE id = $produto_id";
    $result = $conn->query($sql_prod);

    if (!$result || $result->num_rows === 0) {
        http_response_code(404);
        echo json_encode(["erro" => "Produto não encontrado."]);
        exit;
    }

    $produto = $result->fetch_assoc();
    $estoque_atual = intval($produto['quantidade_estoque']);

    
    if ($quantidade > $estoque_atual) {
        http_response_code(400);
        echo json_encode([
            "erro" => "Saída não permitida: estoque insuficiente.",
            "estoque_atual" => $estoque_atual,
            "quantidade_solicitada" => $quantidade
        ]);
        exit;
    }

    
    $novo_estoque = $estoque_atual - $quantidade;

   
    $conn->query("UPDATE produtos SET quantidade_estoque = $novo_estoque WHERE id = $produto_id");

    
    $sql_log = "INSERT INTO movimentacoes (produto_id, usuario_id, tipo, quantidade, data_hora) 
                VALUES ($produto_id, $usuario_id, 'saida', $quantidade, NOW())";
    $conn->query($sql_log);

    echo json_encode([
        "sucesso" => true,
        "mensagem" => "Saída de estoque realizada com sucesso!",
        "novo_saldo" => $novo_estoque
    ]);
}
?>