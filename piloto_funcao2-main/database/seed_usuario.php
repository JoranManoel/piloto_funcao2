<?php
!
include __DIR__ . "/../config/conexao.php";

$nome = "Administrador Padrão";
$email = "admin@almoxarifado.com";
$senha = password_hash("admin123", PASSWORD_DEFAULT);
$tipo = "administrador";

$sql = "INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $nome, $email, $senha, $tipo);

if ($stmt->execute()) {
    echo "Usuário administrador criado com sucesso! (email: admin@almoxarifado.com / senha: admin123)";
} else {
    echo "Erro ao criar usuário: " . $stmt->error;
}
?>
