<?php
$host = 'sqlXXX.infinityfree.com';
$dbname = 'if0_XXXXXXXX_nombre';
$username = 'if0_XXXXXXXX';
$password = 'TU_PASSWORD_MYSQL';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('No se pudo conectar con la base de datos. Revisa config/database.php.');
}
