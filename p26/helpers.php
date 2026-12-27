<?php
declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function validasi_mhs(array $data): array
{
    $rinci = [];
    $nama = trim((string)($data['nama'] ?? ''));
    $nim = trim((string)($data['nim'] ?? ''));
    $email = trim((string)($data['email'] ?? ''));

    if ($nama === '') {
        $rinci['nama'] = 'Nama wajib diisi.';
    } elseif (mb_strlen($nama) > 50) {
        $rinci['nama'] = 'Nama maksimal 50 karakter.';
    }
    if (!preg_match('/^\d{8}$/', $nim)) {
        $rinci['nim'] = 'NIM harus tepat 8 digit angka.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $rinci['email'] = 'Email wajib diisi dengan format yang valid.';
    } elseif (mb_strlen($email) > 50) {
        $rinci['email'] = 'Email maksimal 50 karakter.';
    }
    return $rinci;
}
