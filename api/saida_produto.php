<?php
 include "../config/conexao.php";

 $dados = json_decode(file_get_contents("php://input"));

 $produto_id = intval($dados->produto_id ?? 0);
 $quantidade = intval($dados->quantidade ?? 0);
 $usuario_id = intval($dados->usuario_id ?? 0);

 $sql = "SELECT quantidade FROM produtos WHERE id = $produto_id";
 $result = $conn->query($sql);

 if (!$result || $result->num_rows == 0) {
    echo json_encode([
        "erro" => true,
        "mensagem" => "Produto não encontrado."
    ]);
    exit;
}

 $produto = $result->fetch_assoc();
 $saldo = intval($produto["quantidade"]);

 if ($quantidade > $saldo) {

    echo json_encode([
        "erro" => true,
        "mensagem" => "Saída não permitida: estoque insuficiente. Disponível: $saldo. Solicitado: $quantidade."
    ]);

    exit;
}

 $sql = "UPDATE produtos
 SET quantidade = quantidade - $quantidade
 WHERE id = $produto_id";

 if ($conn->query($sql)) {

    $sqlMov = "INSERT INTO movimentacoes
    (produto_id,tipo,quantidade,usuario_id)
    VALUES
    ($produto_id,'saida',$quantidade,$usuario_id)";

    $conn->query($sqlMov);

    echo json_encode([
        "erro"=>false,
        "mensagem"=>"Saída registrada com sucesso."
    ]);

}else{

    echo json_encode([
        "erro"=>true,
        "mensagem"=>"Erro ao registrar saída."
    ]);

}
?>