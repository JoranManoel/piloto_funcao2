php seed_usuario.php<?php
// =========================================================
// Script para criar o usuário ADMINISTRADOR padrão do sistema.
// Execute este arquivo UMA VEZ (pelo navegador ou via terminal
// com "php seed_usuario.php") depois de rodar o schema.sql.
//
// Login padrão criado:
//   email: admin@almoxarifado.com
//   senha: admin123
// =========================================================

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
