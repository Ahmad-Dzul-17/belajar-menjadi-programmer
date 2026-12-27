<?php

require_once __DIR__ . '/db.php';

function users_semua(): array {
    global $pdo;

    return $pdo->query(
        "SELECT id, name, email, created_at
         FROM users ORDER BY id DESC"
    )->fetchAll();
}

function users_cari(int $id): array|false {
    global $pdo;

    $stmt = $pdo->prepare(
        "SELECT id, name, email FROM users WHERE id = :id"
    );

    $stmt->execute(['id' => $id]);

    return $stmt->fetch();
}

function users_tambah(array $data): void {
    global $pdo;

    $stmt = $pdo->prepare(
        "INSERT INTO users (name, email, password)
         VALUES (:name, :email, :password)"
    );

    $stmt->execute([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => password_hash(
            $data['password'],
            PASSWORD_DEFAULT
        )
    ]);
}

function users_ubah(int $id, array $data): void {
    global $pdo;

    $stmt = $pdo->prepare(
        "UPDATE users
         SET name = :name, email = :email
         WHERE id = :id"
    );

    $stmt->execute([
        'name' => $data['name'],
        'email' => $data['email'],
        'id' => $id
    ]);
}

function users_hapus(int $id): void {
    global $pdo;

    $stmt = $pdo->prepare(
        "DELETE FROM users WHERE id = :id"
    );

    $stmt->execute(['id' => $id]);
}
