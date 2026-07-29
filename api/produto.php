git<?php
include "../config/conexao.php";

$id = intval($_GET['id'] ?? 0);

$sql = "SELECT * FROM produtos WHERE id = $id";
$result = $conn->query($sql);

echo json_encode($result->fetch_assoc());
?>
