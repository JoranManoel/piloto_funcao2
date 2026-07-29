<?php
include "../config/conexao.php";

$dados = json_decode(file_get_contents("php://input"));

$produto_id = intval($dados->produto_id ?? 0);
$quantidade = intval($dados->quantidade ?? 0);
$usuario_id = intval($dados->usuario_id ?? 0);

// ATENÇÃO: esta versão do sistema ainda NÃO verifica se há saldo
// suficiente em estoque antes de registrar a saída. Isso permite que
// o estoque fique negativo, gerando divergências no controle de materiais.

$sql = "UPDATE produtos SET quantidade = quantidade - $quantidade WHERE id = $produto_id";
$result = $conn->query($sql);

if ($result) {
    $sqlMov = "INSERT INTO movimentacoes (produto_id, tipo, quantidade, usuario_id) 
               VALUES ($produto_id, 'saida', $quantidade, $usuario_id)";
    $conn->query($sqlMov);
    echo json_encode(["mensagem" => "Saída registrada com sucesso"]);
} else {
    echo json_encode(["mensagem" => "Erro ao registrar saída"]);
}
?>
