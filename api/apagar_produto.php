<?php
session_start();
include 'config/database.php'; // Usa a conexão $conn com mysqli


if (!isset($_SESSION['perfil']) || $_SESSION['perfil'] !== 'administrador') {
    http_response_code(403);
    die(json_encode(["erro" => "Acesso negado: apenas administradores podem excluir produtos."]));
}

$id = $_GET['id'] ?? null;

if ($id) {
    
    $stmt = $conn->prepare("DELETE FROM produtos WHERE id = ?");
    
    
    $stmt->bind_param("i", $id);
    
    
    if ($stmt->execute()) {
        echo json_encode(["sucesso" => "Produto excluído com sucesso."]);
    } else {
        http_response_code(500);
        echo json_encode(["erro" => "Erro ao excluir produto: " . $stmt->error]);
    }

    $stmt->close();
} else {
    http_response_code(400);
    echo json_encode(["erro" => "ID do produto não informado."]);
}
?>