<?php

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/mahasiswa_repo.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(404);
    exit('404: Data tidak ditemukan.');
}

$mhs = mhs_cari($id);

if (!$mhs) {
    http_response_code(404);
    exit('404: Data tidak ditemukan.');
}

$data = $mhs;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $data = [
        'nama' => trim($_POST['nama'] ?? ''),
        'nim' => trim($_POST['nim'] ?? ''),
        'email' => trim($_POST['email'] ?? '')
    ];

    $errors = validasi_mhs($data);

    if (!$errors) {
        mhs_ubah($id, $data);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
</head>
<body>

<h2>Edit Mahasiswa</h2>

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

    <button type="submit">Simpan Perubahan</button>

</form>

<a href="index.php">Kembali</a>

</body>
</html>
