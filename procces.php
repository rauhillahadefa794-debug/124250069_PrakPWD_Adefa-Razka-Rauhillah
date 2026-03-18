<?php

$nama = $_POST['nama'];
$umur = $_POST['umur'];
$jk = $_POST['jk'];
$keluhan = $_POST['keluhan'];
$layanan = $_POST['layanan'];


$biaya = [
    "Dokter Umum" => 50000,
    "Dokter Spesialis" => 100000
];

$total = $biaya[$layanan];

//buat umur
if ($umur < 12) {
    $kategori = "Anak-anak";
} elseif ($umur < 60) {
    $kategori = "Dewasa";
} else {
    $kategori = "Lansia";
}

//logic nih bos
$rekomendasi = [];

if (strpos(strtolower($keluhan), "batuk") !== false) {
    $rekomendasi[] = "Minum air hangat";
}
if (strpos(strtolower($keluhan), "demam") !== false) {
    $rekomendasi[] = "Istirahat cukup";
}else {
    $rekomendasi[] = "akan dihubungi lebih lanjut melalui WA <br> 
    <a href='tel:1234567890' class='text-black'>atau coba Hubungi</a>";
}



$hasilRekomendasi = implode(",", $rekomendasi);

// munculin semuanyee
header("Location: succes.php?nama=" . urlencode($nama) .
       "&kategori=" . urlencode($kategori) .
       "&biaya=" . urlencode($total) .
       "&rekomendasi=" . urlencode($hasilRekomendasi));

exit();
?>