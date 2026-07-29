<?php
// =========================================================
// Script para criar o usuário ADMINISTRADOR padrão.
// Execute apenas uma vez.
// Login:
//   E-mail: admin@almoxarifado.com
//   Senha : admin123
// =========================================================

include __DIR__ . "/../config/conexao.php";

$nome  = "Administrador Padrão";
$email = "admin@almoxarifado.com";
$senha = password_hash("admin123", PASSWORD_DEFAULT);
$tipo  = "administrador";

// Verifica se o administrador já existe
$sql = "SELECT id FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Erro ao preparar consulta: " . $conn->error);
}

$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "O usuário administrador já está cadastrado.";
    $stmt->close();
    $conn->close();
    exit;
}

$stmt->close();

// Insere o administrador
$sql = "INSERT INTO usuarios (nome, email, senha, tipo)
        VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Erro ao preparar inserção: " . $conn->error);
}

$stmt->bind_param("ssss", $nome, $email, $senha, $tipo);

if ($stmt->execute()) {
    echo "=========================================\n";
    echo "Administrador criado com sucesso!\n";
    echo "E-mail: admin@almoxarifado.com\n";
    echo "Senha : admin123\n";
    echo "=========================================\n";
} else {
    echo "Erro ao criar usuário: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

