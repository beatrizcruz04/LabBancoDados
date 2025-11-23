<?php
require_once 'config.php'; // garante que a sessão esteja ativa

// Destrói todas as variáveis da sessão
$_SESSION = [];

// Apaga o cookie da sessão (opcional, mas recomendado)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destrói a sessão
session_destroy();

// Redireciona para o login
header("Location: index.php");
exit;
