
<?php
require "auth.php";
require "users.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Periksa token CSRF
    if (!csrf_valid()) {
        http_response_code(403);
        exit("403 Forbidden: Token CSRF tidak valid.");
    }

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    // Periksa username dan password
    if (
        isset($users[$username]) &&
        password_verify($password, $users[$username])
    ) {
        session_regenerate_id(true);

        $_SESSION["user"] = $username;

        header("Location: dasbor.php");
        exit;
    } else {
        $error = "Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

<h2>Login Pengguna</h2>

<p style="color:red;">
    <?= e($error) ?>
</p>

<form method="POST">

    <label>Username:</label><br>
    <input type="text" name="username" required>
    <br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required>
    <br><br>

    <input type="hidden"
        name="csrf_token"
        value="<?= e(csrf_token()) ?>">

    <button type="submit">Login</button>

</form>

</body>
</html>
