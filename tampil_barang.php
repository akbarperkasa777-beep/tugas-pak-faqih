<?php
include "koneksi.php";

$data = mysqli_query($conn, "SELECT * FROM barang");
?>

<div style="display:flex; justify-content:center; margin-top:30px;">

<table border="1" cellpadding="10" cellspacing="0" style="text-align:center; min-width:400px;">
<tr style="background:#3b82f6; color:white;">
    <th>Nama</th>
    <th>Harga</th>
    <th>Aksi</th>
</tr>

<?php while ($d = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $d['nama_barang']; ?></td>
    <td>Rp <?= number_format($d['harga']); ?></td>
    <td>
        <a href="hapus_barang.php?id=<?= $d['id_barang']; ?>" 
           style="background:#ef4444;color:white;padding:5px 10px;border-radius:5px;text-decoration:none;">
           Hapus
        </a>
    </td>
</tr>
<?php } ?>

</table>

</div>