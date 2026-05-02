<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

$barang = mysqli_query($conn,"SELECT * FROM barang WHERE stok > 0");
?>

<!DOCTYPE html>
<html>
<head>
<title>Kasir</title>

<style>
body{
  margin:0;
  font-family:'Segoe UI',sans-serif;
  background:#f1f5f9;
  transition:0.3s;
}

/* DARK MODE */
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
  box-shadow:0 2px 10px rgba(0,0,0,0.05);
}
.dark .header{background:#1e293b;}

.toggle{
  cursor:pointer;
  background:#e2e8f0;
  padding:6px 10px;
  border-radius:6px;
}
.dark .toggle{
  background:#334155;
  color:white;
}

/* CONTAINER */
.container{
  max-width:900px;
  margin:30px auto;
}

/* CARD */
.card{
  background:white;
  padding:20px;
  border-radius:15px;
  box-shadow:0 5px 15px rgba(0,0,0,0.08);
  margin-bottom:20px;
}
.dark .card{background:#1e293b;}

/* FORM */
input, select{
  width:100%;
  padding:10px;
  margin-bottom:10px;
  border-radius:6px;
  border:1px solid #ccc;
}
.dark input, .dark select{
  background:#0f172a;
  color:white;
  border:1px solid #334155;
}

/* BUTTON */
button{
  width:100%;
  padding:12px;
  background:#22c55e;
  color:white;
  border:none;
  border-radius:6px;
}

/* RESULT */
.result{
  background:#22c55e;
  color:white;
  padding:10px;
  border-radius:8px;
  text-align:center;
  margin-bottom:10px;
}

/* TABLE */
table{
  width:100%;
  text-align:center;
  border-collapse:collapse;
}
th{
  background:#3b82f6;
  color:white;
  padding:10px;
}
td{
  padding:10px;
}
.dark th{background:#2563eb;}
.dark td{border-bottom:1px solid #334155;}
</style>

</head>

<body id="body">

<div class="header">
  <b>💰 Kasir</b>

  <div style="display:flex;gap:10px;align-items:center;">
    <span class="toggle" onclick="toggleMode()">🌙 Mode</span>
    <a href="logout.php">Logout</a>
  </div>
</div>

<div class="container">

<!-- TRANSAKSI -->
<div class="card">

<h2>Transaksi</h2>

<?php if(isset($_SESSION['hasil'])){ ?>
<div class="result">
  Total: Rp <?= number_format($_SESSION['hasil']['total']); ?><br>
  Bayar: Rp <?= number_format($_SESSION['hasil']['bayar']); ?><br>
  Kembalian: Rp <?= number_format($_SESSION['hasil']['kembalian']); ?>
</div>
<?php unset($_SESSION['hasil']); } ?>

<form method="POST" action="proses_transaksi.php">

<select name="id_barang" required>
<option value="">-- Pilih Barang --</option>
<?php while($b=mysqli_fetch_assoc($barang)){ ?>
<option value="<?= $b['id_barang']; ?>">
<?= $b['nama_barang']; ?> (Rp <?= number_format($b['harga']); ?> | Stok: <?= $b['stok']; ?>)
</option>
<?php } ?>
</select>

<input type="number" name="jumlah" placeholder="Jumlah beli" required>
<input type="number" name="bayar" placeholder="Uang bayar" required>

<button>💳 Proses</button>

</form>

</div>

<!-- RIWAYAT -->
<div class="card">

<h3>Riwayat Transaksi</h3>

<table>
<tr>
<th>No</th>
<th>Total</th>
<th>Bayar</th>
<th>Kembalian
  git config --global user.email "akbarperkasa777@gmail.com"
   git config --global user.name "akbarperkasa777-beep"
</th>
</tr>

<?php
$no=1;
$data = mysqli_query($conn,"SELECT * FROM transaksi ORDER BY id_transaksi DESC LIMIT 5");

while($d=mysqli_fetch_assoc($data)){
?>
<tr>
<td><?= $no++; ?></td>
<td>Rp <?= number_format($d['total']); ?></td>
<td>Rp <?= number_format($d['bayar']); ?></td>
<td>Rp <?= number_format($d['kembalian']); ?></td>
</tr>
<?php } ?>

</table>

</div>

</div>

<script>
function toggleMode(){
  document.getElementById("body").classList.toggle("dark");
}
</script>

</body>
</html>