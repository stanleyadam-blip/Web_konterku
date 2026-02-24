<?php
session_start();
if (empty($_SESSION['username'])) {
    header("location:../index.php");
    exit;
}

require "../config/koneksi.php";

// 1. GET DATA BEFORE EDITING
if (!isset($_GET['id'])) {
    echo "<script>alert('ID Barang tidak ditemukan!'); window.location='tampil_barang.php';</script>";
    exit;
}

$id = mysqli_real_escape_string($konek, $_GET['id']);
$query = "SELECT * FROM tb_barang WHERE idbarang = '$id'";
$result = mysqli_query($konek, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<script>alert('Data barang tidak ditemukan!'); window.location='tampil_barang.php';</script>";
    exit;
}

// 2. UPDATE LOGIC
if (isset($_POST['update'])) {
    $namabrg  = mysqli_real_escape_string($konek, $_POST['namabrg']);
    $brand    = mysqli_real_escape_string($konek, $_POST['brand']);
    $kategori = mysqli_real_escape_string($konek, $_POST['kategori']);
    $jumlah   = $_POST['jumlah'];
    $harga    = $_POST['harga'];

    // Check if user uploaded a new image
    if (!empty($_FILES['upload']['name'])) {
        $nama_file   = time() . '_' . $_FILES['upload']['name']; // Added timestamp to prevent duplicate names
        $lokasi_file = $_FILES['upload']['tmp_name'];
        $tujuan      = "../gambar/$nama_file";

        if (move_uploaded_file($lokasi_file, $tujuan)) {
            $query_update = "UPDATE tb_barang SET 
                namabrg='$namabrg', brand='$brand', kategori='$kategori', 
                jumlah='$jumlah', harga='$harga', gambar='$nama_file' 
                WHERE idbarang='$id'";
        }
    } else {
        // Update without changing the image
        $query_update = "UPDATE tb_barang SET 
            namabrg='$namabrg', brand='$brand', kategori='$kategori', 
            jumlah='$jumlah', harga='$harga' 
            WHERE idbarang='$id'";
    }

    if (mysqli_query($konek, $query_update)) {
        echo "<script>alert('✅ Data Berhasil Diperbarui!'); window.location='tampil_barang.php';</script>";
    } else {
        echo "<script>alert('❌ Error: " . mysqli_error($konek) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang :: <?php echo $data['namabrg']; ?></title>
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
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid var(--glass-border);
            border-radius: 25px;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
            color: white;
            text-align: center;
        }

        .input-group {
            position: relative;
            margin-bottom: 25px;
            text-align: left;
        }

        .input-group input, .input-group select {
            width: 100%;
            padding: 12px 15px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            border-radius: 10px;
            color: white;
            font-size: 1rem;
            outline: none;
            box-sizing: border-box;
        }

        .input-group label {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.9rem;
            color: rgba(255,255,255,0.6);
            pointer-events: none;
            transition: 0.3s;
        }

        /* Floating Label CSS */
        .input-group input:focus + label,
        .input-group input:not(:placeholder-shown) + label,
        .input-group select:focus + label,
        .input-group select:valid + label {
            top: -10px;
            left: 10px;
            font-size: 0.75rem;
            color: var(--accent);
            background: #7155af;
            padding: 0 5px;
        }

        .current-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid var(--glass-border);
            margin-bottom: 10px;
        }

        .btn-update {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: #00d2ff;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-update:hover { background: #0099cc; transform: translateY(-2px); }
        
        .btn-back {
            display: inline-block;
            margin-top: 20px;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<div class="form-card">
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <lottie-player src="https://assets9.lottiefiles.com/packages/lf20_2omr5gpu.json"
                   background="transparent" speed="1"
                   style="width:100px; height:100px; margin: 0 auto;" loop autoplay></lottie-player>
    
    <h2>EDIT BARANG</h2>
    <p style="margin-bottom: 30px; opacity: 0.8;">ID: #<?php echo $data['idbarang']; ?></p>

    <form method="POST" enctype="multipart/form-data">
        <div class="input-group">
            <input type="text" name="namabrg" value="<?php echo htmlspecialchars($data['namabrg']); ?>" placeholder=" " required>
            <label>Nama Barang</label>
        </div>

        <div class="input-group">
            <input type="text" name="brand" value="<?php echo htmlspecialchars($data['brand']); ?>" placeholder=" " required>
            <label>Brand</label>
        </div>

        <div class="input-group">
            <select name="kategori" required>
                <option value="" disabled hidden></option>
                <?php
                $kat_query = mysqli_query($konek, "SELECT * FROM tb_kategori ORDER BY nama_kategori ASC");
                while ($r = mysqli_fetch_array($kat_query)) {
                    $sel = ($data['kategori'] == $r['nama_kategori']) ? "selected" : "";
                    echo "<option value='$r[nama_kategori]' $sel style='color:black;'>$r[nama_kategori]</option>";
                }
                ?>
            </select>
            <label>Kategori</label>
        </div>

        <div style="display: flex; gap: 15px;">
            <div class="input-group" style="flex: 1;">
                <input type="number" name="jumlah" value="<?php echo $data['jumlah']; ?>" placeholder=" " required>
                <label>Jumlah</label>
            </div>
            <div class="input-group" style="flex: 2;">
                <input type="number" name="harga" value="<?php echo $data['harga']; ?>" placeholder=" " required>
                <label>Harga (Rp)</label>
            </div>
        </div>

        <div style="text-align: left; margin-bottom: 25px;">
            <label style="font-size: 0.8rem; opacity: 0.7;">Gambar Saat Ini:</label><br>
            <img src="../gambar/<?php echo $data['gambar']; ?>" class="current-img"><br>
            <label style="font-size: 0.8rem; opacity: 0.7;">Ganti Gambar (Kosongkan jika tidak diganti):</label>
            <input type="file" name="upload" style="margin-top: 5px; font-size: 0.8rem;">
        </div>

        <button type="submit" name="update" class="btn-update">SIMPAN PERUBAHAN</button>
    </form>

    <a href="tampil_barang.php" class="btn-back"><i class="fa fa-arrow-left"></i> Kembali ke Daftar</a>
</div>

</body>
</html>