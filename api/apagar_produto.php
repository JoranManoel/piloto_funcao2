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

 $sql = "SELECT quantidade FROM produtos WHERE id = $id";
 $result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    echo json_encode([
        "erro" => true,
        "mensagem" => "Produto não encontrado."
    ]);
    exit;
}

 $produto = $result->fetch_assoc();

 if ($produto["quantidade"] > 0) {
    echo json_encode([
        "erro" => true,
        "mensagem" => "Não é possível excluir um produto que ainda possui estoque."
    ]);
    exit;
}

 $sql = "DELETE FROM produtos WHERE id = $id";

 if ($conn->query($sql)) {

    echo json_encode([
        "erro" => false,
        "mensagem" => "Produto removido com sucesso."
    ]);

} else {

    echo json_encode([
        "erro" => true,
        "mensagem" => "Erro ao remover produto."
    ]);

}

 $conn->close();

?>