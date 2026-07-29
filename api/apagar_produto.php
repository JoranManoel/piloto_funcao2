<?php
include "../config/conexao.php";

$id = intval($_GET['id'] ?? 0);

$sql = "DELETE FROM produtos WHERE id = $id";
$result = $conn->query($sql);

if ($result) {
    echo json_encode(["mensagem" => "Produto removido com sucesso"]);
} else {
    echo json_encode(["mensagem" => "Erro ao remover produto"]);
}
?>
