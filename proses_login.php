<?php
session_start();
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    // Validasi kosong
    if (empty($user) || empty($pass)) {
        header("Location: login.php?error=kosong");
        exit;
    }

    // Ambil data user
    $data = mysqli_query($conn, "SELECT * FROM users WHERE username='$user'");
    $d = mysqli_fetch_assoc($data);

    // Cek user ditemukan
    if ($d) {

        // Cek password
        if ($pass == $d['password']) {

            // Simpan session
            $_SESSION['id_user'] = $d['id_user'];
            $_SESSION['role']    = $d['role'];

            // Redirect sesuai role
            if ($d['role'] === 'admin') {
                header("Location: admin.php");
            } elseif ($d['role'] === 'kasir') {
                header("Location: kasir.php");
            } else {
                header("Location: login.php?error=role");
            }
            exit;

        } else {
            header("Location: login.php?error=password");
            exit;
        }

    } else {
        header("Location: login.php?error=user");
        exit;
    }

} else {
    header("Location: login.php");
    exit;
}
?>