<?php
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $jenis = $_POST['jenis'] ?? '';
    $lembar = trim($_POST['lembar'] ?? '');

    // Validasi nama
    if ($nama === '') {
        $errors[] = "Nama tidak boleh kosong!";
    }

    // Validasi lembar
    if ($lembar === '') {
        $errors[] = "Jumlah lembar wajib diisi!";
    } elseif (!filter_var($lembar, FILTER_VALIDATE_INT)) {
        $errors[] = "Jumlah lembar harus berupa angka bulat!";
    } elseif ((int)$lembar < 1) {
        $errors[] = "Jumlah lembar tidak boleh nol atau negatif!";
    }

    // Validasi jenis
    if (!in_array($jenis, ['HVS', 'Art Paper'], true)) {
        $errors[] = "Silakan pilih jenis HVS atau Art Paper!";
    }

    if (empty($errors)) {
        $total = hitungFotokopi($jenis, (int)$lembar);

        echo "<h3>Data Berhasil Dihitung</h3>";
        echo "Nama: " . htmlspecialchars($nama) . "<br>";
        echo "Jenis: " . htmlspecialchars($jenis) . "<br>";
        echo "Lembar: " . (int)$lembar . "<br>";
        echo "Total: Rp " . number_format($total, 0, ',', '.');
    }
}

function hitungFotokopi($jenis, $lembar) {
    $harga = ($jenis === 'HVS') ? 300 : 1000;

    $total = $harga * $lembar;

    if ($lembar > 100) {
        $total *= 0.9;
    }

    return $total;
}

// Tampilkan pesan error
foreach ($errors as $error) {
    echo "<p style='color:red;'>Error: " . htmlspecialchars($error) . "</p>";
}
?>

<form method="post">
    <input type="text" name="nama" placeholder="Nama"
        value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">

    <br><br>

    <input type="number" name="lembar" placeholder="Jumlah lembar"
        value="<?= htmlspecialchars($_POST['lembar'] ?? '') ?>">

    <br><br>

    <select name="jenis">
        <option value="">Pilih Jenis</option>
        <option value="HVS">HVS</option>
        <option value="Art Paper">Art Paper</option>
    </select>

    <br><br>

    <button type="submit">Hitung</button>
</form>