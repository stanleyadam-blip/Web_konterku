<?php
session_start();
if (empty($_SESSION['username'])) {
    header("location:index.php");
}

include "../config/koneksi.php";

$id = $_GET['id'];

$hapus = mysqli_query($konek, "DELETE FROM tb_barang WHERE idbarang='$id'");

if ($hapus) {
    echo "<script>
            alert('Data berhasil dihapus!');
            document.location.href='tampil_barang.php';
          </script>";
} else {
    echo "<script>
            alert('Data gagal dihapus!');
            document.location.href='tampil_barang.php';
          </script>";
}
?>