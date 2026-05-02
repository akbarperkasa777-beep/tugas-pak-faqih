<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "koneksi.php";
include "function.php";

// Cegah akses langsung
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST)) {
    header("Location: kasir.php");
    exit;
}

// Ambil data
$harga  = $_POST['harga'] ?? 0;
$diskon = $_POST['diskon'] ?? 0;
$bayar  = $_POST['bayar'] ?? 0;

// Validasi
if ($harga <= 0 || $bayar <= 0) {
    header("Location: kasir.php?error=kosong");
    exit;
}

$harga  = (int)$harga;
$diskon = (int)$diskon;
$bayar  = (int)$bayar;

// Hitung
$total = hitungDiskon($harga, $diskon);

// Cek uang kurang
if ($bayar < $total) {
    header("Location: kasir.php?error=kurang");
    exit;
}

$kembalian = hitungKembalian($bayar, $total);

// Simpan
$user_id = $_SESSION['id_user'] ?? 1;

mysqli_query($conn, "INSERT INTO transaksi VALUES ('', NOW(), '$total', '$bayar', '$kembalian', '$user_id')");
?>

<link rel="stylesheet" href="style.css">

<div class="content">
  <div class="card" style="max-width:500px;margin:auto;text-align:center;">

    <h2>🧾 Struk Transaksi</h2>
    <hr>

    <p><b>Total</b></p>
    <h3>Rp <?= number_format($total); ?></h3>

    <p>Bayar: Rp <?= number_format($bayar); ?></p>
    <p>Kembalian: Rp <?= number_format($kembalian); ?></p>

    <hr>

    <p style="color:gray;">Terima kasih telah berbelanja 🙏</p>

    <br>

    <a class="btn btn-success" href="kasir.php">🔄 Transaksi Lagi</a>
    <a class="btn btn-primary" href="tampil_transaksi.php">📊 Lihat Laporan</a>

  </div>
</div>