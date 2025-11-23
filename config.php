<?php
// ============================================
// DataZen - Configurações e conexão com BD
// ============================================

// DADOS DO BANCO (InfinityFree)
$host = "sql311.infinityfree.com";
$dbname = "if0_40224314_init_db";   // <-- confirme o nome exato do banco (acho que é esse)
$user = "if0_40224314";
$pass = "bibica1106";

// CONEXÃO PDO
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar ao banco: " . $e->getMessage());
}

// INICIAR SESSÃO (apenas 1x)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// URL base do site (se quiser usar futuramente)
define('BASE_URL', 'https://datazen.infinityfreeapp.com/');
