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

 $email = $conn->real_escape_string(trim($dados["email"] ?? ""));
 $senha = trim($dados["senha"] ?? "");

 if (empty($email) || empty($senha)) {
    echo json_encode([
        "erro" => true,
        "mensagem" => "Informe o e-mail e a senha."
    ]);
    exit;
}

 $sql = "SELECT * FROM usuarios WHERE email = '$email' LIMIT 1";
 $result = $conn->query($sql);

 if (!$result || $result->num_rows == 0) {

    echo json_encode([
        "erro" => true,
        "mensagem" => "Usuário não encontrado."
    ]);

    exit;
}

 $usuario = $result->fetch_assoc();

 if (!password_verify($senha, $usuario["senha"])) {

    echo json_encode([
        "erro" => true,
        "mensagem" => "Senha incorreta."
    ]);

    exit;
}

 echo json_encode([
    "erro" => false,
    "mensagem" => "Login realizado com sucesso.",
    "usuario" => [
        "id" => $usuario["id"],
        "nome" => $usuario["nome"],
        "email" => $usuario["email"],
        "tipo" => $usuario["tipo"]
    ]
]);

 $conn->close();

?>