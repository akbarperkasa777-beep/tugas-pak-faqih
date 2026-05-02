<?php
function hitungDiskon($harga, $diskon) {
    return $harga - ($harga * $diskon / 100);
}

function hitungKembalian($bayar, $total) {
    return $bayar - $total;
}
?>