<?php
header('Content-Type: application/json');
session_start();
include "../config/conexao.php";

// Valida se o perfil logado é administrador
if (!isset($_SESSION['perfil']) || $_SESSION['perfil'] !== 'administrador') {
    http_response_code(403);
    echo json_encode(["erro" => "Acesso negado: apenas administradores podem excluir produtos."]);
    exit;
}

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    $sql = "DELETE FROM produtos WHERE id = $id";
    if ($conn->query($sql)) {
        echo json_encode(["mensagem" => "Produto excluído com sucesso."]);
    } else {
        http_response_code(500);
        echo json_encode(["erro" => "Erro ao excluir produto do banco de dados."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["erro" => "ID do produto inválido."]);
}
?>