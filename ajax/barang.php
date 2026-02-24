<?php
include '../config/koneksi.php';

$keyword = $_GET['keyword'];

$query = mysqli_query($konek, "SELECT * FROM barang 
            WHERE namabrg LIKE '%$keyword%' 
            OR brand LIKE '%$keyword%' 
            OR kategori LIKE '%$keyword%'");

$i = 1;
?>

<div id="container">
    <table class="styled-table" border="2">
        <tr class="judul">
            <th>No</th>
            <th>Nama Barang</th>
            <th>Brand</th>
            <th>Kategori</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>

        <?php
        while ($row = mysqli_fetch_assoc($query)) {
        ?>
        <tr class="isi">
            <td align="center"><?php echo $i; ?></td>
            <td align="left"><?php echo $row['namabrg']; ?></td>
            <td align="left"><?php echo $row['brand']; ?></td>
            <td align="left"><?php echo $row['kategori']; ?></td>
            <td align="center"><?php echo $row['jumlah']; ?></td>
            <td align="left">Rp. <?php echo $row['harga']; ?></td>
            <td align="center">
                <img src="../gambar/<?php echo $row['gambar']; ?>" width="70" height="70">
            </td>
            <td align="center">
                <a style="text-decoration:none" href="../edit_barang.php?id=<?php echo $row['idbarang']; ?>">Edit</a> |
                <a style="text-decoration:none" href="../hapus_barang.php?id=<?php echo $row['idbarang']; ?>"
                   onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php
            $i++;
        }
        ?>
    </table>
</div>