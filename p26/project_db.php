<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
$host = $config['PROJECT_DB_HOST'] ?? ($config['DB_HOST'] ?? '127.0.0.1');
$port = $config['PROJECT_DB_PORT'] ?? ($config['DB_PORT'] ?? '3306');
$name = $config['PROJECT_DB_NAME'] ?? 'panganara';
$user = $config['PROJECT_DB_USER'] ?? ($config['DB_USER'] ?? 'root');
$pass = $config['PROJECT_DB_PASS'] ?? ($config['DB_PASS'] ?? '');
$dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
$projectPdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
