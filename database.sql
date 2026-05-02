CREATE DATABASE mini_kasir;
USE mini_kasir;

CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(100),
    role ENUM('admin','kasir')
);

INSERT INTO users VALUES
('', 'admin', '123', 'admin'),
('', 'kasir', '123', 'kasir');

CREATE TABLE barang (
    id_barang INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100),
    harga INT,
    stok INT
);

CREATE TABLE transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total INT,
    bayar INT,
    kembalian INT,
    user_id INT
);