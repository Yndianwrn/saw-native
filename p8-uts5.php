
<?php
$errors = [];
$struk = false;

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

function hitungFotokopi($jenis, $lembar) {
    $harga = ($jenis === 'HVS') ? 300 : 1000;
    $subtotal = $harga * $lembar;
    $diskon = ($lembar > 100) ? $subtotal * 0.10 : 0;

    return [
        'harga' => $harga,
        'subtotal' => $subtotal,
        'diskon' => $diskon,
        'total' => $subtotal - $diskon
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $jenis = $_POST['jenis'] ?? '';
    $lembar = trim($_POST['lembar'] ?? '');

    if ($nama === '') {
        $errors[] = "Nama wajib diisi!";
    }

    if ($lembar === '') {
        $errors[] = "Jumlah lembar wajib diisi!";
    } elseif (!preg_match('/^[0-9]+$/', $lembar)) {
        $errors[] = "Jumlah lembar harus berupa angka bulat!";
    } elseif ((int)$lembar < 1) {
        $errors[] = "Jumlah lembar minimal 1!";
    }

    if (!in_array($jenis, ['HVS', 'Art Paper'], true)) {
        $errors[] = "Jenis kertas tidak valid!";
    }

    if (empty($errors)) {
        $hasil = hitungFotokopi($jenis, (int)$lembar);
        $struk = true;
    }
}
?>

<h2>Form Fotokopi</h2>

<?php foreach ($errors as $error): ?>
    <p style="color:red;">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </p>
<?php endforeach; ?>

<form method="post">
    <input type="text" name="nama"
        placeholder="Nama pelanggan"
        value="<?= htmlspecialchars($_POST['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

    <br><br>

    <select name="jenis">
        <option value="">Pilih Jenis Kertas</option>
        <option value="HVS">HVS</option>
        <option value="Art Paper">Art Paper</option>
    </select>

    <br><br>

    <input type="number" name="lembar"
        placeholder="Jumlah lembar"
        min="1"
        value="<?= htmlspecialchars($_POST['lembar'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

    <br><br>

    <button type="submit">Hitung dan Cetak Struk</button>
</form>

<?php if ($struk): ?>
    <hr>
    <h2>STRUK FOTOKOPI</h2>

    <p>Nama Pelanggan:
        <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>Jenis Kertas:
        <?= htmlspecialchars($jenis, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>Jumlah Lembar: <?= (int)$lembar ?></p>

    <p>Harga Satuan: <?= rupiah($hasil['harga']) ?></p>

    <p>Subtotal: <?= rupiah($hasil['subtotal']) ?></p>

    <p>Diskon: <?= rupiah($hasil['diskon']) ?></p>

    <h3>Total Pembayaran: <?= rupiah($hasil['total']) ?></h3>
<?php endif; ?>
