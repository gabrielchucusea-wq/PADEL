<?php
// Configuración de la base de datos - EDITA según tu entorno
$db_host = '127.0.0.1';
$db_name = 'tienda_padel';
$db_user = 'root';
$db_pass = '';

$dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";
try {
    $pdo = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('DB error: ' . $e->getMessage());
}
// Iniciar sesión en cada script que lo requiera con session_start() en functions.php
?>