<?php include "koneksi.php"; ?>
<?php include "sidebar.php"; ?>

<div class="content">

<!-- FORM -->
<div class="card" style="max-width:400px;margin:20px auto;text-align:center;">
<h3>Tambah Barang</h3>

<form method="POST" action="simpan_barang.php">

<div style="text-align:left;margin-bottom:10px;">
  <label>Nama</label>
  <input type="text" name="nama" style="width:100%;padding:8px;">
</div>

<div style="text-align:left;margin-bottom:10px;">
  <label>Harga</label>
  <input type="number" name="harga" style="width:100%;padding:8px;">
</div>

<div style="text-align:left;margin-bottom:10px;">
  <label>Stok</label>
  <input type="number" name="stok" style="width:100%;padding:8px;">
</div>

<button class="btn btn-primary" style="width:100%;">Simpan</button>

</form>
</div>

<!-- TABEL -->
<div class="card" style="max-width:800px;margin:20px auto;text-align:center;">
<h3>Data Barang</h3>

<table class="table" style="text-align:center;margin-top:15px;">
<tr>
<th>No</th>
<th>Nama</th>
<th>Harga</th>
<th>Stok</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
$data = mysqli_query($conn,"SELECT * FROM barang");
while($d = mysqli_fetch_assoc($data)){
?>
<tr>
<td><?= $no++; ?></td>
<td><?= $d['nama_barang']; ?></td>
<td>Rp <?= number_format($d['harga']); ?></td>
<td><?= $d['stok']; ?></td>
<td>
<a class="btn btn-danger" href="hapus_barang.php?id=<?= $d['id_barang']; ?>">
Hapus
</a>
</td>
</tr>
<?php } ?>

</table>

</div>

</div>