<?php

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/mahasiswa_repo.php';

$errors = [];
$data = [
    'nama' => '',
    'nim' => '',
    'email' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $data = [
        'nama' => trim($_POST['nama'] ?? ''),
        'nim' => trim($_POST['nim'] ?? ''),
        'email' => trim($_POST['email'] ?? '')
    ];

    $errors = validasi_mhs($data);

    if (!$errors) {
        mhs_tambah($data);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
</head>
<body>

<h2>Tambah Mahasiswa</h2>

<form method="POST">

    <input type="hidden" name="csrf"
           value="<?= e(csrf_token()) ?>">

    <label>Nama</label><br>
    <input type="text" name="nama"
           value="<?= e($data['nama']) ?>">
    <p><?= e($errors['nama'] ?? '') ?></p>

    <label>NIM</label><br>
    <input type="text" name="nim"
           value="<?= e($data['nim']) ?>">
    <p><?= e($errors['nim'] ?? '') ?></p>

    <label>Email</label><br>
    <input type="email" name="email"
           value="<?= e($data['email']) ?>">
    <p><?= e($errors['email'] ?? '') ?></p>

    <button type="submit">Simpan</button>

</form>

<a href="index.php">Kembali</a>

</body>
</html>
