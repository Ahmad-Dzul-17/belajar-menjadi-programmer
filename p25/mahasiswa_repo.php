<?php

require_once __DIR__ . '/db.php';

function mhs_semua(): array {
    global $pdo;

    $stmt = $pdo->query(
        "SELECT * FROM mahasiswa ORDER BY id DESC"
    );

    return $stmt->fetchAll();
}

function mhs_cari(int $id): array|false {
    global $pdo;

    $stmt = $pdo->prepare(
        "SELECT * FROM mahasiswa WHERE id = :id"
    );

    $stmt->execute(['id' => $id]);

    return $stmt->fetch();
}

function mhs_tambah(array $data): void {
    global $pdo;

    $stmt = $pdo->prepare(
        "INSERT INTO mahasiswa (nama, nim, email)
         VALUES (:nama, :nim, :email)"
    );

    $stmt->execute([
        'nama' => $data['nama'],
        'nim' => $data['nim'],
        'email' => $data['email']
    ]);
}

function mhs_ubah(int $id, array $data): void {
    global $pdo;

    $stmt = $pdo->prepare(
        "UPDATE mahasiswa
         SET nama = :nama, nim = :nim, email = :email
         WHERE id = :id"
    );

    $stmt->execute([
        'nama' => $data['nama'],
        'nim' => $data['nim'],
        'email' => $data['email'],
        'id' => $id
    ]);
}

function mhs_hapus(int $id): void {
    global $pdo;

    $stmt = $pdo->prepare(
        "DELETE FROM mahasiswa WHERE id = :id"
    );

    $stmt->execute(['id' => $id]);
}
