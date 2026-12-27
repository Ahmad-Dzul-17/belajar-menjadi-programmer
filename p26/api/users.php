<?php

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/users_repo.php';

$action = $_POST['action'] ?? '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($action === 'hapus') {
        if (!$id || $id < 1) {
            http_response_code(400);
            exit('ID tidak valid.');
        }

        users_hapus($id);
        header('Location: users.php');
        exit;
    }

    $data = [
        'name' => trim($_POST['name'] ?? ''),
        'email' => trim($_POST['email'] ?? '')
    ];

    if ($data['name'] === '') {
        $errors['name'] = 'Nama wajib diisi.';
    }

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email tidak valid.';
    }

    if ($action === 'tambah') {
        $password = $_POST['password'] ?? '';

        if ($password === '') {
            $errors['password'] = 'Password wajib diisi.';
        }
    }

    if (!$errors) {
        try {
            if ($action === 'tambah') {
                $data['password'] = $password;
                users_tambah($data);
            } elseif ($action === 'ubah' && $id && $id > 0) {
                users_ubah($id, $data);
            } else {
                http_response_code(400);
                exit('Permintaan tidak valid.');
            }

            header('Location: users.php');
            exit;

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors['email'] = 'Email sudah digunakan.';
            } else {
                throw $e;
            }
        }
    }
}


$edit = null;
$editId = null;

if (isset($_GET['edit'])) {
    $editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
} elseif (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && $action === 'ubah'
) {
    $editId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}

if ($editId !== null) {
    if (!$editId || $editId < 1 || !($edit = users_cari($editId))) {
        http_response_code(404);
        exit('404: Data tidak ditemukan.');
    }
}

$users = users_semua();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Users</title>
</head>
<body>

<h2>CRUD Users - Proyek Panganara</h2>

<h3><?= $edit ? 'Edit User' : 'Tambah User' ?></h3>

<form method="POST">

    <input type="hidden" name="csrf"
           value="<?= e(csrf_token()) ?>">

    <input type="hidden" name="action"
           value="<?= $edit ? 'ubah' : 'tambah' ?>">

    <?php if ($edit): ?>
        <input type="hidden" name="id"
               value="<?= (int)$edit['id'] ?>">
    <?php endif; ?>

    <label>Nama</label><br>
    <input type="text" name="name"
           value="<?= e($edit['name'] ?? $_POST['name'] ?? '') ?>">
    <p><?= e($errors['name'] ?? '') ?></p>

    <label>Email</label><br>
    <input type="email" name="email"
           value="<?= e($edit['email'] ?? $_POST['email'] ?? '') ?>">
    <p><?= e($errors['email'] ?? '') ?></p>

    <?php if (!$edit): ?>
        <label>Password</label><br>
        <input type="password" name="password">
        <p><?= e($errors['password'] ?? '') ?></p>
    <?php endif; ?>

    <button type="submit">
        <?= $edit ? 'Simpan Perubahan' : 'Tambah User' ?>
    </button>

    <?php if ($edit): ?>
        <a href="users.php">Batal</a>
    <?php endif; ?>

</form>

<hr>

<h3>Daftar Users</h3>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Tanggal Dibuat</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($users as $user): ?>
    <tr>
        <td><?= (int)$user['id'] ?></td>
        <td><?= e($user['name']) ?></td>
        <td><?= e($user['email']) ?></td>
        <td><?= e($user['created_at']) ?></td>
        <td>
            <a href="users.php?edit=<?= (int)$user['id'] ?>">
                <button>Edit</button>
            </a>

            <form method="POST" style="display:inline">
                <input type="hidden" name="csrf"
                       value="<?= e(csrf_token()) ?>">

                <input type="hidden" name="action" value="hapus">

                <input type="hidden" name="id"
                       value="<?= (int)$user['id'] ?>">

                <button type="submit"
                        onclick="return confirm('Hapus user?')">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
