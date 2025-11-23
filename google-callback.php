<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config.php';
session_start(); // garante que a sessão esteja iniciada

if (!isset($_GET['code'])) {
    echo "Código de autenticação não recebido.";
    exit;
}

// Obtém o token usando o código de autorização
$token = $googleClient->fetchAccessTokenWithAuthCode($_GET['code']);

// Verifica se o token foi retornado corretamente
if (!isset($token['access_token'])) {
    echo "Erro ao autenticar com Google. Token não retornado corretamente.";
    var_dump($token); // debug
    exit;
}

// Define o token no client
$googleClient->setAccessToken($token['access_token']);

// Obtém informações do usuário
$google_oauth = new Google_Service_Oauth2($googleClient);
$google_account_info = $google_oauth->userinfo->get();

$email     = $google_account_info->email;
$nome      = $google_account_info->name;
$google_id = $google_account_info->id;

// Conecta ao banco
$mysqli = db_connect();

// Verifica se o usuário já existe
$stmt = $mysqli->prepare("SELECT id_usuario, nome, papel FROM usuario WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($id, $nome_existente, $papel);

if ($stmt->fetch()) {
    // Usuário já existe -> login
    $_SESSION['user_id']   = $id;
    $_SESSION['user_name'] = $nome_existente;
    $_SESSION['user_role'] = $papel;
} else {
    // Novo usuário -> cadastro automático
    $stmt->close();

    $papel = 'usuario'; // papel padrão
    $senha_hash = '';   // vazio, se a coluna permitir NULL ou valor vazio

    $stmt = $mysqli->prepare("INSERT INTO usuario (nome, email, senha_hash, papel) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        echo "Erro ao preparar INSERT: " . $mysqli->error;
        exit;
    }

    $stmt->bind_param("ssss", $nome, $email, $senha_hash, $papel);
    if (!$stmt->execute()) {
        echo "Erro ao executar INSERT: " . $stmt->error;
        exit;
    }

    $_SESSION['user_id']   = $stmt->insert_id;
    $_SESSION['user_name'] = $nome;
    $_SESSION['user_role'] = $papel;
}

$stmt->close();
$mysqli->close();

// Redireciona para a página de clientes
header('Location: /datazen/clientes/list.php');
exit;
?>
