<?php 
session_start();
include "koneksi.php";

// proteksi
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

// ambil nama user (opsional)
$nama_user = $_SESSION['username'] ?? 'Admin';

// statistik
$total_barang = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as jml FROM barang"))['jml'];
$total_transaksi = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as jml FROM transaksi"))['jml'];
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(total) as total FROM transaksi"))['total'] ?? 0;

// data grafik (7 hari terakhir)
$labels = [];
$dataChart = [];

$q = mysqli_query($conn, "
    SELECT DATE(tanggal) as tgl, SUM(total) as total 
    FROM transaksi
    WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(tanggal)
");

while($row = mysqli_fetch_assoc($q)){
    $labels[] = $row['tgl'];
    $dataChart[] = (int)$row['total'];
}

// transaksi terbaru
$recent = mysqli_query($conn,"SELECT * FROM transaksi ORDER BY id_transaksi DESC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
  margin:0;
  font-family:'Segoe UI',sans-serif;
  background:#f1f5f9;
  transition:0.3s;
}
.dark{
  background:#0f172a;
  color:white;
}

/* HEADER */
.header{
  background:white;
  padding:15px 25px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  box-shadow:0 2px 10px rgba(0,0,0,0.05);
}
.dark .header{background:#1e293b;}

.logout{
  background:#ef4444;
  color:white;
  padding:8px 12px;
  border-radius:6px;
  text-decoration:none;
}

/* CONTAINER */
.container{
  max-width:1100px;
  margin:30px auto;
  padding:0 15px;
}

/* GRID */
.grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
  gap:20px;
}

/* CARD */
.card{
  padding:20px;
  border-radius:15px;
  color:white;
}

.bg1{background:linear-gradient(135deg,#4f46e5,#6366f1);}
.bg2{background:linear-gradient(135deg,#22c55e,#16a34a);}
.bg3{background:linear-gradient(135deg,#f59e0b,#f97316);}

/* BOX */
.box{
  background:white;
  padding:20px;
  border-radius:15px;
  margin-top:20px;
}
.dark .box{background:#1e293b;}

/* TABLE */
table{
  width:100%;
  border-collapse:collapse;
  text-align:center;
}
th{
  background:#3b82f6;
  color:white;
  padding:10px;
}
td{
  padding:10px;
}

/* MENU */
.menu{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
  gap:15px;
  margin-top:20px;
}
.menu a{
  text-align:center;
  padding:20px;
  border-radius:12px;
  color:white;
  text-decoration:none;
}
.m1{background:#3b82f6;}
.m2{background:#16a34a;}

/* TOGGLE */
.toggle{
  cursor:pointer;
  background:#e2e8f0;
  padding:6px 10px;
  border-radius:6px;
}
.dark .toggle{background:#334155;color:white;}
</style>

</head>

<body id="body">

<div class="header">
  <div>
    <b>📊 Dashboard</b><br>
    <small>Login sebagai: <?= $nama_user; ?></small>
  </div>

  <div>
    <span class="toggle" onclick="toggleMode()">🌙 Mode</span>
    <a href="logout.php" class="logout">Logout</a>
  </div>
</div>

<div class="container">

<!-- STAT -->
<div class="grid">
  <div class="card bg1">
    <h4>Total Barang</h4>
    <h2><?= $total_barang; ?></h2>
  </div>

  <div class="card bg2">
    <h4>Total Transaksi</h4>
    <h2><?= $total_transaksi; ?></h2>
  </div>

  <div class="card bg3">
    <h4>Pendapatan</h4>
    <h2>Rp <?= number_format($total_pendapatan); ?></h2>
  </div>
</div>

<!-- CHART -->
<div class="box">
  <h3>📈 Grafik Penjualan (7 Hari)</h3>
  <canvas id="myChart"></canvas>
</div>

<!-- TRANSAKSI TERBARU -->
<div class="box">
  <h3>🧾 Transaksi Terbaru</h3>

  <table>
    <tr>
      <th>No</th>
      <th>Total</th>
      <th>Bayar</th>
      <th>Kembalian</th>
    </tr>

    <?php $no=1; while($d=mysqli_fetch_assoc($recent)){ ?>
    <tr>
      <td><?= $no++; ?></td>
      <td>Rp <?= number_format($d['total']); ?></td>
      <td>Rp <?= number_format($d['bayar']); ?></td>
      <td>Rp <?= number_format($d['kembalian']); ?></td>
    </tr>
    <?php } ?>
  </table>
</div>

<!-- MENU -->
<div class="menu">
  <a href="barang.php" class="m1">📦 Kelola Barang</a>
  <a href="tampil_transaksi.php" class="m2">📜 Lihat Transaksi</a>
</div>

</div>

<script>
// chart
const ctx = document.getElementById('myChart');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: <?= json_encode($labels); ?>,
    datasets: [{
      label: 'Pendapatan',
      data: <?= json_encode($dataChart); ?>,
      borderWidth: 3,
      tension: 0.3
    }]
  }
});

// dark mode
function toggleMode(){
  document.getElementById("body").classList.toggle("dark");
}
</script>

</body>
</html>