<?php
// Connexion PDO. Modifiez ces valeurs ou définissez des variables d'environnement.
$dsn  = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4',
    getenv('DB_HOST') ?: 'localhost', getenv('DB_NAME') ?: 'cafeteria_chcl');
try {
    $pdo = new PDO($dsn, getenv('DB_USER') ?: 'root', getenv('DB_PASS') ?: '', [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    die('Connexion impossible à la base de données.');
}
