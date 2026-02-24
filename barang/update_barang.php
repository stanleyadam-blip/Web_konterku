<?php
session_start();
if (empty($_SESSION['username'])) {
    header("location:index.php");
}

include "config/koneksi.php";

$lokasi_file = $_FILES['upload']['tmp_name'];
$nama_file = $_FILES['upload']['name'];

// Apabila gambar tidak diganti
if (empty($lokasi_file)) {
    mysqli_query($konek, "UPDATE barang SET 
        namabrg = '$_POST[namabrg]',
        id_kategori = '$_POST[kategori]',
        brand = '$_POST[brand]',
        jumlah = '$_POST[jumlah]',
        harga = '$_POST[harga]'
        WHERE idbarang = '$_POST[id]'");
} else {
    // Apabila gambar diganti
    move_uploaded_file($lokasi_file, "gambar/$nama_file");
    mysqli_query($konek, "UPDATE barang SET 
        namabrg = '$_POST[namabrg]',
        id_kategori = '$_POST[kategori]',
        brand = '$_POST[brand]',
        jumlah = '$_POST[jumlah]',
        harga = '$_POST[harga]',
        gambar = '$nama_file'
        WHERE idbarang = '$_POST[id]'");
}

// Kembali ke halaman tampil_barang
header("location:tampil_barang.php");
?>