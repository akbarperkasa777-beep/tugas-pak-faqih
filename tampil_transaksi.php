<?php include "koneksi.php"; ?>
<?php include "sidebar.php"; ?>

<div class="content">

<div class="card">

<h3 style="text-align:center;">📊 Laporan Transaksi</h3>

<!-- FILTER -->
<form method="GET" style="text-align:center; margin-bottom:15px;">
  Dari: 
  <input type="date" name="dari" value="<?= $_GET['dari'] ?? '' ?>">

  Sampai: 
  <input type="date" name="sampai" value="<?= $_GET['sampai'] ?? '' ?>">

  <button type="submit">Filter</button>
  <a href="tampil_transaksi.php">Reset</a>
</form>

<table class="table" style="text-align:center;">
<tr style="background:#3b82f6;color:white;">
<th>No</th>
<th>Tanggal</th>
<th>Total</th>
<th>Bayar</th>
<th>Kembalian</th>
</tr>

<?php
$no = 1;
$total_semua = 0;

// Ambil filter
$dari   = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';

// Query dasar
$query = "SELECT * FROM transaksi";

// Jika ada filter
if ($dari && $sampai) {
    $query .= " WHERE DATE(tanggal) BETWEEN '$dari' AND '$sampai'";
}

// Jalankan query
$data = mysqli_query($conn, $query);

while($d = mysqli_fetch_assoc($data)){
    $total_semua += $d['total'];
?>
<tr style="background:<?= $no % 2 == 0 ? '#f1f5f9' : 'white'; ?>">
<td><?= $no++; ?></td>
<td><?= $d['tanggal']; ?></td>
<td>Rp <?= number_format($d['total']); ?></td>
<td>Rp <?= number_format($d['bayar']); ?></td>
<td>Rp <?= number_format($d['kembalian']); ?></td>
</tr>
<?php } ?>

<!-- TOTAL -->
<tr style="background:#22c55e;color:white;font-weight:bold;">
<td colspan="2">TOTAL</td>
<td colspan="3">Rp <?= number_format($total_semua); ?></td>
</tr>

</table>

</div>

</div>