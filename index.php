<?php
require_once 'config.php';
session_start();

// Se já estiver logada, vai direto pro dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $senha = trim($_POST['senha']);

    if (!empty($username) && !empty($senha)) {
        $stmt = $pdo->prepare("SELECT * FROM usuario WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $username]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && $usuario['senha'] === $senha) {
            $_SESSION['user_id'] = $usuario['id'];
            $_SESSION['user_nome'] = $usuario['nome'];
            header('Location: dashboard.php');
            exit;
        } else {
            $erro = "Usuário ou senha incorretos.";
        }
    } else {
        $erro = "Preencha todos os campos.";
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Terapia del Benessere — Login</title>
  <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body class="login-bg">
  <div class="login-card">
    <img src="Logo_Datazen.png" alt="Logo DataZen" class="login-logo">
    <h1>Terapia del Benessere</h1>
      <h5>by Datazen</h5>

    <form method="POST" action="">
      <input type="text" name="username" placeholder="Usuário" required>
      <input type="password" name="senha" placeholder="Senha" required>
      <button type="submit">Entrar</button>
    </form>

    <?php if ($erro): ?>
      <p class="erro-msg"><?php echo htmlspecialchars($erro); ?></p>
    <?php endif; ?>
  </div>
</body>
</html>
