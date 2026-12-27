<?php
declare(strict_types=1);

$envPath = __DIR__ . '/.env';

if (!is_file($envPath)) {
    throw new RuntimeException(
        'File .env tidak ditemukan.'
    );
}

$config = parse_ini_file(
    $envPath,
    false,
    INI_SCANNER_RAW
);

if ($config === false) {
    throw new RuntimeException(
        'File .env tidak dapat dibaca.'
    );
}
