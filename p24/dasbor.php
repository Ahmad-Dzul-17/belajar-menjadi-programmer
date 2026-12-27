
<?php
require "auth.php";

require_login();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>

<h2>Selamat Datang, <?= e($_SESSION["user"]) ?>!</h2>

<p>Login berhasil. Kamu sekarang berada di dashboard.</p>

<form method="POST" action="logout.php">

    <input type="hidden"
        name="csrf_token"
        value="<?= e(csrf_token()) ?>">

    <button type="submit">Logout</button>

</form>

</body>
</html>
