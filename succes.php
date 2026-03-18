<head>
    <title>HealthCare+</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="css/stylee.css">
</head>

        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">

        <!-- Kiri -->
        <a class="navbar-brand">HealthCare+</a>

        <!-- Kanan -->
        <div class="d-flex align-items-center gap-3 ms-auto">
            <a href="index.php" class="btn btn-light btn-sm">Home</a>
            <a href="register.php" class="btn btn-light btn-sm">Daftar</a>
            <a href="tel:1234567890" class="text-white">Hubungi</a>
            <a href="https://maps.app.goo.gl/F56ZezZdiQ5gUPUR7" class="text-white">Alamat</a>
            <a href="https://mail.google.com/mail/u/0/?hl=en#inbox" class="text-white">Email</a>
        </div>

    </div>
</nav>

<?php

$nama = $_GET['nama'];
$kategori = $_GET['kategori'];
$biaya = $_GET['biaya'];
$rekomendasi = $_GET['rekomendasi'];

// ubah jadi array lagi
$listRekomendasi = explode(",", $rekomendasi);

?>

<div class="container mt-5">
    <h2>✅ Pendaftaran Berhasil</h2>

    <p>Nama: <?= $nama ?></p>
    <p>Kategori: <?= $kategori ?></p>
    <p>Total Biaya: Rp <?= number_format($biaya, 0, ',', '.') ?></p>

    <h4>Rekomendasi:</h4>
    <ul>
        <?php foreach ($listRekomendasi as $r) { ?>
            <li><?= $r ?></li>
        <?php } ?>
    </ul>
</div>