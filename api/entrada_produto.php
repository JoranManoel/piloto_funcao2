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

 $produto_id = intval($dados["produto_id"] ?? 0);
 $quantidade = intval($dados["quantidade"] ?? 0);
 $usuario_id = intval($dados["usuario_id"] ?? 0);

 if ($produto_id <= 0) {
    echo json_encode([
        "erro" => true,
        "mensagem" => "Produto inválido."
    ]);
    exit;
}

 if ($quantidade <= 0) {
    echo json_encode([
        "erro" => true,
        "mensagem" => "A quantidade deve ser maior que zero."
    ]);
    exit;
}

 if ($usuario_id <= 0) {
    echo json_encode([
        "erro" => true,
        "mensagem" => "Usuário inválido."
    ]);
    exit;
}

 $sql = "SELECT id FROM produtos WHERE id = $produto_id";
 $result = $conn->query($sql);

 if (!$result || $result->num_rows == 0) {
    echo json_encode([
        "erro" => true,
        "mensagem" => "Produto não encontrado."
    ]);
    exit;
}

 $sql = "UPDATE produtos
        SET quantidade = quantidade + $quantidade
        WHERE id = $produto_id";

 if ($conn->query($sql)) {

    $sqlMov = "INSERT INTO movimentacoes
    (produto_id, tipo, quantidade, usuario_id)
    VALUES
    ($produto_id, 'entrada', $quantidade, $usuario_id)";

    $conn->query($sqlMov);

    echo json_encode([
        "erro" => false,
        "mensagem" => "Entrada registrada com sucesso."
    ]);

} else {

    echo json_encode([
        "erro" => true,
        "mensagem" => "Erro ao registrar entrada."
    ]);

}

 $conn->close();

?>