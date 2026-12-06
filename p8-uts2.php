<?php
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $nim = trim($_POST['nim'] ?? '');
    $tahun = trim($_POST['tahun'] ?? '');

    if ($nama === '') {
        $errors[] = 'Nama wajib diisi';
    }

    if ($nim === '') {
        $errors[] = 'NIM wajib diisi';
    }

    if (!ctype_digit($tahun) || (int)$tahun < 1900 || (int)$tahun > (int)date('Y')) {
        $errors[] = 'Tahun harus angka 1900–' . date('Y');
    }

    if (!$errors) {
        echo "<p>Tersimpan:</p>";
        echo "<p>Nama: " . htmlspecialchars($nama) . "</p>";
        echo "<p>NIM: " . htmlspecialchars($nim) . "</p>";
        echo "<p>Tahun: " . htmlspecialchars($tahun) . "</p>";
    }
}

foreach ($errors as $e) {
    echo "<p style='color:red'>" . htmlspecialchars($e) . "</p>";
}
?>

<form method="post">
    <input name="nama" placeholder="Nama"
        value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">

    <input name="nim" placeholder="NIM"
        value="<?= htmlspecialchars($_POST['nim'] ?? '') ?>">

    <input name="tahun" placeholder="Tahun"
        value="<?= htmlspecialchars($_POST['tahun'] ?? '') ?>">

    <button type="submit">Simpan</button>
</form>