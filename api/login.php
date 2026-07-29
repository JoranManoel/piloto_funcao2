<?php
include "../config/conexao.php";

$dados = json_decode(file_get_contents("php://input"));

$email = $conn->real_escape_string($dados->email ?? "");
$senha = $dados->senha ?? "";

$sql = "SELECT * FROM usuarios WHERE email = '$email'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $usuario = $result->fetch_assoc();

    if (password_verify($senha, $usuario['senha'])) {
        echo json_encode([
            "mensagem" => "Login realizado com sucesso",
            "usuario" => [
                "id" => $usuario['id'],
                "nome" => $usuario['nome'],
                "email" => $usuario['email'],
                "tipo" => $usuario['tipo']
            ]
        ]);
    } else {
        echo json_encode(["mensagem" => "Senha incorreta"]);
    }
} else {
    echo json_encode(["mensagem" => "Usuário não encontrado"]);
}
?>
