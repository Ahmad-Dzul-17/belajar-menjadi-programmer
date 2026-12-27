<?php
declare(strict_types=1);

function mhs_semua(PDO $pdo): array
{
    return $pdo->query('SELECT id, nama, nim, email, reg_date FROM mahasiswa ORDER BY id DESC')->fetchAll();
}

function mhs_cari(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT id, nama, nim, email, reg_date FROM mahasiswa WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function mhs_tambah(PDO $pdo, array $data): int
{
    $stmt = $pdo->prepare('INSERT INTO mahasiswa (nama, nim, email) VALUES (:nama, :nim, :email)');
    $stmt->execute(['nama' => $data['nama'], 'nim' => $data['nim'], 'email' => $data['email']]);
    return (int)$pdo->lastInsertId();
}

function mhs_ubah(PDO $pdo, int $id, array $data): bool
{
    $stmt = $pdo->prepare('UPDATE mahasiswa SET nama = :nama, nim = :nim, email = :email WHERE id = :id');
    $stmt->execute(['nama' => $data['nama'], 'nim' => $data['nim'], 'email' => $data['email'], 'id' => $id]);
    return $stmt->rowCount() > 0;
}

function mhs_hapus(PDO $pdo, int $id): bool
{
    $stmt = $pdo->prepare('DELETE FROM mahasiswa WHERE id = :id');
    $stmt->execute(['id' => $id]);
    return $stmt->rowCount() > 0;
}
