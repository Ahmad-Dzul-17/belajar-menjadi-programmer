<?php

require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/mahasiswa_repo.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(403);
    exit('403 Forbidden: Gunakan form POST.');
}

require_csrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('ID tidak valid.');
}

mhs_hapus($id);

header('Location: index.php');
exit;
