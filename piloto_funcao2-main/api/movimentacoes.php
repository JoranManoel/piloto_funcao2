<?php
include "../config/conexao.php";

$sql = "SELECT m.*, p.nome AS produto_nome, u.nome AS usuario_nome
        FROM movimentacoes m
        LEFT JOIN produtos p ON p.id = m.produto_id
        LEFT JOIN usuarios u ON u.id = m.usuario_id
        ORDER BY m.data_hora DESC";
$result = $conn->query($sql);

echo json_encode($result->fetch_all(MYSQLI_ASSOC));
?>
