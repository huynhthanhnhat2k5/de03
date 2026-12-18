<?php
$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbName = getenv('DB_NAME') ?: 'de04_db';
$dbUser = getenv('DB_USER') ?: 'de04_user';
$dbPass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'de04_pass';

function getDbConnection() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $dsn = "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    return $pdo;
}
