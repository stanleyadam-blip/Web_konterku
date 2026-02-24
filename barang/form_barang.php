<?php
session_start();
include '../config/koneksi.php';

if (empty($_SESSION['username'])) {
    header('location:index.php');
    exit();
}

if (isset($_POST['simpan'])) {

    $namabrg  = mysqli_real_escape_string($konek, $_POST['namabrg']);
    $brand    = mysqli_real_escape_string($konek, $_POST['brand']);
    $kategori = mysqli_real_escape_string($konek, $_POST['kategori']);
    $jumlah   = $_POST['jumlah'];
    $harga    = $_POST['harga'];

    $gambar = $_FILES['upload']['name'];
    $tmp    = $_FILES['upload']['tmp_name'];

    move_uploaded_file($tmp, "../gambar/" . $gambar);

    $query = "INSERT INTO tb_barang 
              (namabrg, brand, kategori, jumlah, harga, gambar) 
              VALUES 
              ('$namabrg','$brand','$kategori','$jumlah','$harga','$gambar')";

    if (mysqli_query($konek, $query)) {
        echo "<script>
                alert('Data berhasil ditambahkan!');
                window.location='tampil_barang.php';
              </script>";
        exit();
    } else {
        die("Query Error: " . mysqli_error($konek));
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Input Data Barang</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root {
    --glass: rgba(255, 255, 255, 0.1);
    --glass-border: rgba(255, 255, 255, 0.2);
    --accent: #00d2ff;
}

body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    background-attachment: fixed;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.form-card {
    background: var(--glass);
    backdrop-filter: blur(20px);
    border: 1px solid var(--glass-border);
    border-radius: 24px;
    padding: 40px;
    width: 100%;
    max-width: 500px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    text-align: center;
}

h2 { color: white; margin-bottom: 5px; font-weight: 600; }
h5 { color: rgba(255,255,255,0.7); margin-bottom: 30px; font-weight: 300; }

.input-group {
    position: relative;
    margin-bottom: 25px;
    text-align: left;
}

.input-group input,
.input-group select {
    width: 100%;
    padding: 12px 0;
    background: transparent;
    border: none;
    border-bottom: 2px solid var(--glass-border);
    color: white;
    font-size: 1rem;
    outline: none;
    transition: 0.3s;
}

.input-group label {
    position: absolute;
    top: 12px;
    left: 0;
    color: rgba(255, 255, 255, 0.5);
    pointer-events: none;
    transition: 0.3s;
}

.input-group input:focus ~ label,
.input-group input:valid ~ label,
.input-group select:focus ~ label,
.input-group select:valid ~ label {
    top: -12px;
    font-size: 0.8rem;
    color: var(--accent);
}

.input-group input:focus,
.input-group select:focus {
    border-bottom: 2px solid var(--accent);
}

.file-input {
    margin-top: 10px;
    font-size: 0.8rem;
    color: white;
}

.btn-submit {
    width: 100%;
    padding: 14px;
    border-radius: 12px;
    border: none;
    background: white;
    color: #764ba2;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 10px;
}

.btn-submit:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    background: var(--accent);
    color: white;
}

.nav-links {
    margin-top: 25px;
    display: flex;
    justify-content: center;
    gap: 20px;
}

.nav-links a {
    color: rgba(255,255,255,0.6);
    text-decoration: none;
    font-size: 0.85rem;
    transition: 0.3s;
}

.nav-links a:hover { color: white; }

.input-group select {
    color: white;
    background: transparent;
}

select option {
    color: black;
}
</style>
</head>
<body>

<div class="form-card">

<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
<lottie-player src="https://assets9.lottiefiles.com/packages/lf20_2omr5gpu.json"
background="transparent" speed="1"
style="width:120px; height:120px; margin: 0 auto;"
loop autoplay></lottie-player>

<h2>INPUT DATA</h2>
<h5>Admin: <?php echo $_SESSION['username']; ?></h5>

<form method="POST" action="" enctype="multipart/form-data">

<div class="input-group">
    <input type="text" name="namabrg" required autocomplete="off">
    <label>Nama Barang</label>
</div>

<div class="input-group">
    <input type="text" name="brand" required autocomplete="off">
    <label>Brand</label>
</div>

<div class="input-group">
    <select name="kategori" required>
        <option value=""></option>
        <?php
        $tampil = mysqli_query($konek, "SELECT * FROM tb_kategori ORDER BY nama_kategori ASC");
        while ($r = mysqli_fetch_array($tampil)) {
            echo "<option value='$r[nama_kategori]'>$r[nama_kategori]</option>";
        }
        ?>
    </select>
    <label>Kategori</label>
</div>

<div style="display: flex; gap: 20px;">
    <div class="input-group" style="flex: 1;">
        <input type="number" name="jumlah" required>
        <label>Jumlah</label>
    </div>
    <div class="input-group" style="flex: 2;">
        <input type="number" name="harga" required>
        <label>Harga (Rp)</label>
    </div>
</div>

<div class="input-group">
    <input type="file" name="upload" class="file-input" required>
    <label style="top: -12px; font-size: 0.8rem;">Upload Gambar</label>
</div>

<button type="submit" name="simpan" class="btn-submit">Simpan Data</button>

</form>

<div class="nav-links">
    <a href="menu.php"><i class="fa fa-arrow-left"></i> Menu Utama</a>
    <a href="tampil_barang.php"><i class="fa fa-table"></i> Lihat Data</a>
</div>

</div>
</body>
</html>