
<?php
require "helpers.php";

$nama = "";
$email = "";
$pesan = "";

$error_nama = "";
$error_email = "";
$sukses = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $pesan = trim($_POST["pesan"] ?? "");

    if ($nama === "") {
        $error_nama = "Nama tidak boleh kosong.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_email = "Email tidak valid.";
    }

    if ($error_nama === "" && $error_email === "") {
        $sukses = "Pesan berhasil dikirim!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Kontak</title>
</head>
<body>

<h2>Form Kontak</h2>

<form method="post">
    <label>Nama:</label><br>
    <input type="text" name="nama"
        value="<?= e($nama) ?>">
    <span style="color:red;">
        <?= e($error_nama) ?>
    </span>
    <br><br>

    <label>Email:</label><br>
    <input type="text" name="email"
        value="<?= e($email) ?>">
    <span style="color:red;">
        <?= e($error_email) ?>
    </span>
    <br><br>

    <label>Pesan:</label><br>
    <textarea name="pesan"><?= e($pesan) ?></textarea>
    <br><br>

    <button type="submit">Kirim</button>
</form>

<p style="color:green;"><?= e($sukses) ?></p>

</body>
</html>
