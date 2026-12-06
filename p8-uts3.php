<?php
function hitungFotokopi($jenis, $lembar) {
    if ($jenis == "HVS") {
        $harga = 300;
    } elseif ($jenis == "Art Paper") {
        $harga = 1000;
    } else {
        return 0;
    }

    $total = $harga * $lembar;

    if ($lembar > 100) {
        $total *= 0.9;
    }

    return $total;
}

echo hitungFotokopi('HVS', 200);
?>