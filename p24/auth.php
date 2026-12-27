
<?php

require_once "helpers.php";

session_start();

// Membuat token CSRF
function csrf_token(): string {
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf_token"];
}

// Memeriksa token CSRF
function csrf_valid(): bool {
    $token = $_POST["csrf_token"] ?? "";

    return is_string($token)
        && isset($_SESSION["csrf_token"])
        && hash_equals($_SESSION["csrf_token"], $token);
}

// Memastikan pengguna sudah login
function require_login(): void {
    if (empty($_SESSION["user"])) {
        header("Location: login.php");
        exit;
    }
}
