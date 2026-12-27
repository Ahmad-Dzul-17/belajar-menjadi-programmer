<?php

$config = parse_ini_file(__DIR__ . '/.env');

if ($config === false) {
    die("File .env tidak ditemukan.");
}
