<?php
// verify_token.php
require_once 'conexao.php';
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Método não permitido";
    exit;
}

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (empty($data['id_token'])) {
    http_response_code(400);
    echo "id_token não fornecido.";
    exit;
}

$id_token = $data['id_token'];

// Verifica token via tokeninfo
$verify = file_get_contents("https://oauth2.googleapis.com/tokeninfo?id_token=" . urlencode($id_token));
if (!$verify) {
    http_response_code(400);
    echo "Erro na verificação do token.";
    exit;
}
$payload = json_decode($verify, true);

// Checa client_id
if (!isset($payload['aud']) || $payload['aud'] !== GOOGLE_CLIENT_ID) {
    http_response_code(403);
    echo "Token inválido (client_id mismatch).";
    exit;
}

// Pegando informações do usuário
$email = $payload['email'] ?? null;
$nome = $payload['name'] ?? null;
$picture = $payload['picture'] ?? null;

// Persistir/garantir usuário na tabela usuario
$mysqli = db_connect();
$stmt = $mysqli->prepare("SELECT id, nome, papel FROM usuario WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    // cria usuário operacional por padrão
    $stmt->close();
    $ins = $mysqli->prepare("INSERT INTO usuario (nome, email, papel) VALUES (?, ?, 'operacional')");
    $ins->bind_param("ss", $nome, $email);
    $ins->execute();
    $user_id = $ins->insert_id;
    $ins->close();
} else {
    $stmt->bind_result($user_id, $user_nome, $user_papel);
    $stmt->fetch();
    $stmt->close();
}

// criar sessão
$_SESSION['user_id'] = $user_id;
$_SESSION['user_email'] = $email;
$_SESSION['user_name'] = $nome;

// responde OK (cliente redireciona para dashboard)
echo json_encode(['status'=>'ok']);
exit;
?>
