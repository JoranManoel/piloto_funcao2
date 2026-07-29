<?php
// =========================================================
// Script para criar o usuário ADMINISTRADOR padrão do sistema.
// Execute este arquivo UMA VEZ (pelo navegador ou via terminal
// com "php seed_usuario.php") depois de rodar o schema.sql.
//
// Login padrão criado:
//   email: admin@almoxarifado.com
//   senha: admin123
// =========================================================

 include __DIR__ . "/config.php";

 $nome = "Administrador Padrão";
 $email = "admin@almoxarifado.com";
 $senha = password_hash("admin123", PASSWORD_DEFAULT);
 $tipo = "administrador";

 $verifica = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
 $verifica->bind_param("s", $email);
 $verifica->execute();

 $resultado = $verifica->get_result();

 if ($resultado->num_rows > 0) {
    echo "Usuário administrador já existe!";
    exit;
}

 $sql = "INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, ?)";

 $stmt = $conn->prepare($sql);
 $stmt->bind_param("ssss", $nome, $email, $senha, $tipo);

 if ($stmt->execute()) {
    echo "Usuário administrador criado com sucesso!<br>";
    echo "Email: admin@almoxarifado.com<br>";
    echo "Senha: admin123";
} else {
    echo "Erro ao criar usuário: " . $stmt->error;
}

 $conn->close();
?>
