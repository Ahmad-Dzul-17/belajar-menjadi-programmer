<?php

function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, "UTF-8");
}

function validasi_mhs(array $data): array {
    $errors = [];

    $nama = trim($data['nama'] ?? '');
    $nim = trim($data['nim'] ?? '');
    $email = trim($data['email'] ?? '');

    if ($nama === '') {
        $errors['nama'] = 'Nama wajib diisi.';
    } elseif (mb_strlen($nama) > 50) {
        $errors['nama'] = 'Nama maksimal 50 karakter.';
    }

    if (!preg_match('/^[0-9]{8}$/', $nim)) {
        $errors['nim'] = 'NIM harus 8 digit.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email tidak valid.';
    } elseif (strlen($email) > 50) {
        $errors['email'] = 'Email maksimal 50 karakter.';
    }

    return $errors;
}
