
<?php
require "auth.php";

// Logout hanya boleh menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("405 Method Not Allowed");
}

// Periksa token CSRF
if (!csrf_valid()) {
    http_response_code(403);
    exit("403 Forbidden: Token CSRF tidak valid.");
}

// Hapus sesi
session_unset();
session_destroy();

header("Location: login.php");
exit;
