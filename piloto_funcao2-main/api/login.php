<?php

require_once "../config/conexao.php";

$dados = json_decode(file_get_contents("php://input"), true);

if (!$dados) {
    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "JSON inválido."
    ]);

    exit;
}

$email = trim($dados["email"] ?? "");
$senha = trim($dados["senha"] ?? "");

if (empty($email) || empty($senha)) {

    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "E-mail e senha são obrigatórios."
    ]);

    exit;
}

$sql = "SELECT id, nome, email, senha
        FROM usuarios
        WHERE email = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("s", $email);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {

    http_response_code(401);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Usuário ou senha inválidos."
    ]);

    exit;
}

$usuario = $result->fetch_assoc();

if (!password_verify($senha, $usuario["senha"])) {

    http_response_code(401);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Usuário ou senha inválidos."
    ]);

    exit;
}

unset($usuario["senha"]);

echo json_encode([
    "sucesso" => true,
    "mensagem" => "Login realizado com sucesso.",
    "usuario" => $usuario
]);

$stmt->close();
$conn->close();

?>+