<?php

#kuis 2 pemweb r[eval]#

$nama_toko = "Warung Digital Unila";

function hitungTotal($harga_barang) {
    global $nama_toko; 

    echo "<h2>Selamat Datang di $nama_toko</h2>";

    static $jumlah_transaksi = 0;
    $jumlah_transaksi++;

    $harga_barang = number_format($harga_barang, 0, ',', '.');

    echo "Transaksi ke-" . $jumlah_transaksi . "<br>";
    echo "Harga Barang: Rp " . $harga_barang . "<br>";

    echo "<hr>";
}

hitungTotal(15000);
hitungTotal(25000);
hitungTotal(50000);

?>