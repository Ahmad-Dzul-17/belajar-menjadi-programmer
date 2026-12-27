<?php

require_once __DIR__ . '/config.php';

try {
    $host = $config['DB_HOST'];
    $port = $config['DB_PORT'];
    $dbname = $config['DB_NAME'];
    $username = $config['DB_USER'];
    $password = $config['DB_PASS'];

    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

    $pdo = new PDO(
        $dsn,
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
