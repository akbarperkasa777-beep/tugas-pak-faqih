<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama  = $_POST['nama'] ?? '';
    $harga = $_POST['harga'] ?? 0;
    $stok  = $_POST['stok'] ?? 0;

    if (empty($nama) || $harga <= 0 || $stok < 0) {
        $status = "error";
        $pesan  = "Data tidak valid!";
    } else {

        $query = "INSERT INTO barang (nama_barang, harga, stok)
                  VALUES ('$nama', '$harga', '$stok')";

        if (mysqli_query($conn, $query)) {
            $status = "sukses";
            $pesan  = "Data berhasil disimpan!";
        } else {
            $status = "error";
            $pesan  = "Error: " . mysqli_error($conn);
        }
    }

} else {
    header("Location: barang.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Status Simpan</title>

<style>
body {
  margin:0;
  font-family:Arial;
  background:#f1f5f9;
}

/* CARD */
.box {
  max-width:400px;
  margin:100px auto;
  background:white;
  padding:25px;
  border-radius:10px;
  text-align:center;
  box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

/* ICON */
.icon {
  font-size:40px;
  margin-bottom:10px;
}

/* SUCCESS */
.sukses {
  color:#16a34a;
}

/* ERROR */
.error {
  color:#dc2626;
}

/* BUTTON */
.btn {
  display:inline-block;
  margin-top:15px;
  padding:10px 15px;
  border-radius:6px;
  text-decoration:none;
  color:white;
}

.btn-back {
  background:#3b82f6;
}

.btn-back:hover {
  background:#2563eb;
}
</style>

</head>

<body>

<div class="box">

<?php if($status == "sukses"){ ?>
  <div class="icon sukses">✔️</div>
  <h3 class="sukses"><?= $pesan; ?></h3>
<?php } else { ?>
  <div class="icon error">❌</div>
  <h3 class="error"><?= $pesan; ?></h3>
<?php } ?>

<a href="barang.php" class="btn btn-back">Kembali</a>

</div>

</body>
</html>