<?php
declare(strict_types=1);

require_once __DIR__ . '/../api_helpers.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../mahasiswa_repo.php';

$token = ambil_token();

if ($token === null) {
    kirim_json(401, null, 'Token tidak ada');
}

$peran = peran_dari_token($token);

if ($peran === null) {
    kirim_json(401, null, 'Token tidak valid');
}

$metode = $_SERVER['REQUEST_METHOD'];

/* GET boleh menggunakan token baca atau admin */
if ($metode === 'GET') {

    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        if (!ctype_digit((string) $id)) {
            kirim_json(400, null, 'ID harus berupa angka');
        }

        $mahasiswa = mhs_cari($pdo, (int) $id);

        if ($mahasiswa === null) {
            kirim_json(404, null, 'Mahasiswa tidak ditemukan');
        }

        kirim_json(200, $mahasiswa, 'Data mahasiswa ditemukan');
    }

    kirim_json(200, mhs_semua($pdo), 'Daftar mahasiswa');
}

/* POST, PUT, DELETE hanya boleh menggunakan token admin */
if (in_array($metode, ['POST', 'PUT', 'DELETE'], true) && $peran !== 'admin') {
    kirim_json(403, null, 'Akses ditolak. Token admin diperlukan');
}

switch ($metode) {

    case 'POST':

        $data = isian_mhs();
        $id = mhs_tambah($pdo, $data);

        kirim_json(201, [
            'id' => $id,
            'nama' => $data['nama'],
            'nim' => $data['nim'],
            'email' => $data['email']
        ], 'Mahasiswa berhasil ditambahkan');

    case 'PUT':

        if (!isset($_GET['id']) || $_GET['id'] === '') {
            kirim_json(400, null, 'ID wajib diisi');
        }

        if (!ctype_digit((string) $_GET['id'])) {
            kirim_json(400, null, 'ID harus berupa angka');
        }

        $id = (int) $_GET['id'];

        if (mhs_cari($pdo, $id) === null) {
            kirim_json(404, null, 'Mahasiswa tidak ditemukan');
        }

        $data = isian_mhs();
        mhs_ubah($pdo, $id, $data);

        kirim_json(200, mhs_cari($pdo, $id), 'Mahasiswa berhasil diubah');

    case 'DELETE':

        if (!isset($_GET['id']) || $_GET['id'] === '') {
            kirim_json(400, null, 'ID wajib diisi');
        }

        if (!ctype_digit((string) $_GET['id'])) {
            kirim_json(400, null, 'ID harus berupa angka');
        }

        $id = (int) $_GET['id'];

        if (mhs_cari($pdo, $id) === null) {
            kirim_json(404, null, 'Mahasiswa tidak ditemukan');
        }

        mhs_hapus($pdo, $id);

        kirim_json(200, null, 'Mahasiswa berhasil dihapus');

    default:
        kirim_json(405, null, 'Metode tidak diizinkan');
}