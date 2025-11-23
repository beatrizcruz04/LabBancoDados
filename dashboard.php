<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>DataZen — Painel</title>
  <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body class="spa-bg">

  <div class="topbar">
    <div class="brand">
      <img src="Logo_Datazen.png" alt="Logo DataZen" class="logo-top">
      <span>Terapia del Bessere</span>
    </div>
    <a href="logout.php" class="button-logout">Sair</a>
  </div>

  <div class="dashboard-container">
    <h2 class="dash-title">Bem-vinda, <?php echo htmlspecialchars($_SESSION['user_nome']); ?>!</h2>
    <p class="dash-subtitle">O que deseja gerenciar hoje?</p>

    <div class="dash-cards">
      <a href="clientes_list.php" class="dash-card">Clientes</a>
      <a href="massagem_list.php" class="dash-card">Massagens</a>
      <a href="agendamentos_list.php" class="dash-card">Agendamentos</a>
    </div>
  </div>

</body>
</html>
