<?php
declare(strict_types=1);

function luasPersegiPanjang(float $p, float $l): float {
    return $p * $l;
}

echo "Luas: ";
echo luasPersegiPanjang(5, 3);

echo "<br>";

echo luasPersegiPanjang("2 meter", 3);
?>
