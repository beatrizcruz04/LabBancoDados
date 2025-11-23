<?php
// ============================================
// DataZen - Conexão com o banco de dados
// InfinityFree Hosting
// ============================================

function db_connect() {
    // Substitua os valores abaixo pelos que aparecem no painel do InfinityFree
    $servername = "sql311.infinityfree.com"; // ⚠️ Troque pelo seu MySQL Host exato (ex: sql301.infinityfree.com)
    $username   = "if0_40224314";            // Seu nome de usuário do InfinityFree
    $password   = "bibica1106";              // Sua senha do InfinityFree
    $dbname     = "if0_40224314_init_db";    // ⚠️ Troque pelo nome exato do seu banco

    // Cria a conexão
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Verifica erros
    if ($conn->connect_error) {
        die("<strong>Erro ao conectar ao banco:</strong> " . $conn->connect_error);
    }

    // Define charset para evitar problemas com acentuação
    $conn->set_charset("utf8mb4");

    return $conn;
}
?>

