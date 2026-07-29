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

 $dados = json_decode(file_get_contents("php://input"), true);

 if (!$dados) {
    echo json_encode([
        "erro" => true,
        "mensagem" => "Dados inválidos."
    ]);
    exit;
}

 $nome = $conn->real_escape_string(trim($dados["nome"] ?? ""));
 $categoria = $conn->real_escape_string(trim($dados["categoria"] ?? ""));

 if (empty($nome)) {
    echo json_encode([
        "erro" => true,
        "mensagem" => "O nome do produto é obrigatório."
    ]);
    exit;
}

 if (empty($categoria)) {
    echo json_encode([
        "erro" => true,
        "mensagem" => "A categoria é obrigatória."
    ]);
    exit;
}

 $verifica = $conn->query("SELECT id FROM produtos WHERE id = $id");

if (!$verifica || $verifica->num_rows == 0) {
    echo json_encode([
        "erro" => true,
        "mensagem" => "Produto não encontrado."
    ]);
    exit;
}

 $sql = "UPDATE produtos
        SET nome = '$nome',
            categoria = '$categoria'
        WHERE id = $id";

 if ($conn->query($sql)) {

    echo json_encode([
        "erro" => false,
        "mensagem" => "Produto atualizado com sucesso."
    ]);

} else {

    echo json_encode([
        "erro" => true,
        "mensagem" => "Erro ao atualizar produto."
    ]);

}

 $conn->close();

?>