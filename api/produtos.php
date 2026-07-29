<?php
include "../config/conexao.php";

$sql = "SELECT * FROM produtos";
$result = $conn->query($sql);

echo json_encode($result->fetch_all(MYSQLI_ASSOC));
?>
