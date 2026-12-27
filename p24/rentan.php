
<?php
// rentan.php: JANGAN dipakai di aplikasi sungguhan
$q = $_GET["q"] ?? "";
$pw = $_GET["pw"] ?? "";

echo "<p>Hasil pencarian: $q</p>";
echo "<p>Hash kata sandi: " . md5($pw) . "</p>";
