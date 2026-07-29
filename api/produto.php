<?php

 header("Content-Type: application/json");

   include "../config/conexao.php";

 $id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

 if ($id <= 0) {
    echo json_encode([
        "erro" => true,
        "mensagem" => "ID inválido."
    ]);
    exit;
}

 $sql = "SELECT * FROM produtos WHERE id = $id LIMIT 1";
 $result = $conn->query($sql);

 if (!$result || $result->num_rows == 0) {
    echo json_encode([
        "erro" => true,
        "mensagem" => "Produto não encontrado."
    ]);
    exit;
}

 echo json_encode([
    "erro" => false,
    "produto" => $result->fetch_assoc()
]);

 $conn->close();

?>