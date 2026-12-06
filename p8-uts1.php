
<?php

// INPUT
$nama = "Yandi Anuwarrahman";
$jumlah = 120;
$jenis = "Art Paper";

// PROSES
if ($jenis == "HVS") {
    $harga = 300;
} else {
    $harga = 1000;
}

$subtotal = $harga * $jumlah;

if ($jumlah > 100) {
    $diskon = $subtotal * 0.10;
} else {
    $diskon = 0;
}

$total = $subtotal - $diskon;

echo "===== NOTA PEMBELIAN =====<br>";
echo "Nama Pelanggan : $nama<br>";
echo "Jenis Kertas   : $jenis<br>";
echo "Jumlah Lembar  : $jumlah<br>";
echo "Total Bayar    : Rp " . number_format($total, 0, ',', '.') . "<br>";

?>
