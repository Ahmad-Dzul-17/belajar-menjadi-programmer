<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

function kirim_json(int $status, $data = null, ?string $pesan = null): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');

    $hasil = ['status' => $status];

    if ($pesan !== null) {
        $hasil['pesan'] = $pesan;
    }

    if ($data !== null) {
        $hasil['data'] = $data;
    }

    echo json_encode($hasil);
    exit;
}

function baca_json(): array
{
    $isi = file_get_contents('php://input');
    $data = json_decode($isi, true);

    if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
        kirim_json(400, null, 'JSON tidak valid');
    }

    return $data;
}

function isian_mhs(): array
{
    $data = baca_json();
    $rinci = validasi_mhs($data);

    if (!empty($rinci)) {
        kirim_json(422, ['rinci' => $rinci], 'Validasi gagal');
    }

    return [
        'nama' => trim($data['nama']),
        'nim' => trim($data['nim']),
        'email' => trim($data['email'])
    ];
}

/* Mengambil token dari header Authorization */
function ambil_token(): ?string
{
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

    if ($header === '' && function_exists('getallheaders')) {
        $headers = getallheaders();
        $header = $headers['Authorization'] ?? $headers['authorization'] ?? '';
    }

    if (preg_match('/^Bearer\s+(.+)$/i', trim($header), $cocok)) {
        return trim($cocok[1]);
    }

    return null;
}

/* Menentukan peran berdasarkan token */
function peran_dari_token(?string $token): ?string
{
    $config = $GLOBALS['config'] ?? [];

    $admin = $config['API_TOKEN_ADMIN'] ?? '';
    $baca = $config['API_TOKEN_BACA'] ?? '';

    if ($token === null || $token === '') {
        return null;
    }

    if ($admin !== '' && hash_equals($admin, $token)) {
        return 'admin';
    }

    if ($baca !== '' && hash_equals($baca, $token)) {
        return 'baca';
    }

    return null;
}

/* Mengubah exception menjadi respons JSON */
set_exception_handler(function (Throwable $e): void {

    error_log("P26 ERROR: " . $e->getMessage());
    error_log("FILE: " . $e->getFile());
    error_log("LINE: " . $e->getLine());

    kirim_json(500, null, 'Terjadi kesalahan pada server');
});