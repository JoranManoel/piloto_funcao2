<?php

 header("Content-Type: application/json");

 include "../config/conexao.php";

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
 $quantidade = intval($dados["quantidade"] ?? 0);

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

 if ($quantidade < 0) {
    echo json_encode([
        "erro" => true,
        "mensagem" => "A quantidade não pode ser negativa."
    ]);
    exit;
}

 $sql = "INSERT INTO produtos (nome, categoria, quantidade)
        VALUES ('$nome', '$categoria', $quantidade)";

 if ($conn->query($sql)) {

    echo json_encode([
        "erro" => false,
        "mensagem" => "Produto cadastrado com sucesso."
    ]);

} else {

    echo json_encode([
        "erro" => true,
        "mensagem" => "Erro ao cadastrar produto."
    ]);

}

 $conn->close();

?>