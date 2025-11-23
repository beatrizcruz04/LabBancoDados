<?php
// create_admin.php - rode uma vez via navegador para criar a conta admin
require_once 'config.php';

$mysqli = db_connect();

// configure aqui os dados do admin (troque email e senha)
$nome = 'Mihaela Rascol';
$email = 'mihaela@example.com';
$senha = 'senhaSegura123'; // troque para a senha real que desejar
$senha_hash = password_hash($senha, PASSWORD_DEFAULT);
$papel = 'admin';

// checar se já existe
$stmt = $mysqli->prepare("SELECT id_usuario FROM usuario WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "Usuário já existe. Delete manualmente se quiser recriar.";
} else {
    $stmt->close();
    $ins = $mysqli->prepare("INSERT INTO usuario (nome, email, senha_hash, papel) VALUES (?, ?, ?, ?)");
    $ins->bind_param("ssss", $nome, $email, $senha_hash, $papel);
    if ($ins->execute()) {
        echo "Admin criado com sucesso. Email: {$email}";
    } else {
        echo "Erro ao criar admin: " . $mysqli->error;
    }
    $ins->close();
}
$mysqli->close();
?>
