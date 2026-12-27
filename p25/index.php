<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/mahasiswa_repo.php';

$mahasiswa = mhs_semua();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
</head>
<body>

<h2>Data Mahasiswa</h2>

<a href="tambah.php">
<button>Tambah Mahasiswa</button>
</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Email</th>
        <th>Tanggal Daftar</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($mahasiswa as $mhs): ?>
    <tr>
        <td><?= e((string)$mhs['id']) ?></td>
        <td><?= e($mhs['nama']) ?></td>
        <td><?= e($mhs['nim']) ?></td>
        <td><?= e($mhs['email']) ?></td>
        <td><?= e($mhs['reg_date']) ?></td>

        <td>
            <a href="edit.php?id=<?= (int)$mhs['id'] ?>">
                <button>Edit</button>
            </a>
            

            <form method="POST" action="hapus.php"
                  style="display:inline">

                <input type="hidden" name="csrf"
                       value="<?= e(csrf_token()) ?>">

                <input type="hidden" name="id"
                       value="<?= (int)$mhs['id'] ?>">

                <button type="submit"
                        onclick="return confirm('Hapus mahasiswa ini?')">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
