
<?php
require "helpers.php";

$q = $_GET["q"] ?? "";
$pw = $_GET["pw"] ?? "";

$hash = password_hash($pw, PASSWORD_DEFAULT);

echo "<p>Hasil pencarian: " . e($q) . "</p>";
echo "<p>Hash kata sandi: " . $hash . "</p>";

echo "<p>Hasil password_verify: ";
var_dump(password_verify($pw, $hash));
echo "</p>";
