<?php
$nama = $_GET["nama"] ?? "tamu";

echo "Halo, " . htmlspecialchars($nama) . "!";
?>
