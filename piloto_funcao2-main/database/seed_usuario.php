<?php

require_once __DIR__ . "/../config/conexao.php";

$nome = "Administrador";
$email = "admin@almoxarifado.com";
$senha = password_hash("admin123", PASSWORD_DEFAULT);

// Verifica se o usuário já existe
$sql = "SELECT id FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Erro SQL: " . $conn->error);
}

$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    die("O usuário administrador já existe.");
}

$stmt->close();

// Insere o usuário
$sql = "INSERT INTO usuarios (nome, email, senha)
VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Erro SQL: " . $conn->error);
}

$stmt->bind_param("sss", $nome, $email, $senha);

if ($stmt->execute()) {
    echo "Administrador criado com sucesso!<br>";
    echo "Email: admin@almoxarifado.com<br>";
    echo "Senha: admin123";
} else {
    echo "Erro: " . $stmt->error;
}

$stmt->close();
$conn->close();

?>