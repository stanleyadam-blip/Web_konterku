<?php
session_start();
if (empty($_SESSION['username'])) {
    header("location:../index.php");
    exit;
}

require "../config/koneksi.php";

$barang = mysqli_query($konek, "SELECT * FROM tb_barang");

if (isset($_POST['cari'])) {
    $keyword = mysqli_real_escape_string($konek, $_POST['keyword']);
    $barang = mysqli_query($konek, "SELECT * FROM tb_barang 
                WHERE namabrg LIKE '%$keyword%' 
                OR brand LIKE '%$keyword%' 
                OR kategori LIKE '%$keyword%'");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Barang | KonterKu</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
            --accent-purple: #9d50bb;
            --accent-pink: #6e48aa;
            --text-color: #ffffff;
        }

        body {
            margin: 0;
            padding: 20px;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--accent-purple), var(--accent-pink));
            min-height: 100vh;
            color: white;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
        }

        h2 {
            text-align: center;
            letter-spacing: 2px;
            margin-bottom: 25px;
            text-transform: uppercase;
        }

        /* Top Navigation Styling */
        .top-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .nav-buttons {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 18px;
            border-radius: 12px;
            text-decoration: none;
            color: white;
            font-size: 0.9rem;
            border: 1px solid var(--glass-border);
            background: rgba(255, 255, 255, 0.1);
            transition: 0.3s;
            cursor: pointer;
        }

        .btn:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .btn-add { background: #fff; color: var(--accent-purple); font-weight: 600; }
        .btn-logout { color: #ff8c8c; }

        /* Modern Search Bar */
        .search-bar form {
            display: flex;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 5px;
            border: 1px solid var(--glass-border);
        }

        .search-bar input {
            background: transparent;
            border: none;
            padding: 10px;
            color: white;
            outline: none;
            width: 250px;
        }

        .search-bar input::placeholder { color: rgba(255, 255, 255, 0.6); }

        .search-bar button {
            background: white;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            color: var(--accent-purple);
            cursor: pointer;
            font-weight: 600;
        }

        /* Table Styling */
        .table-wrapper {
            overflow-x: auto;
            border-radius: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            font-weight: 600;
            border-bottom: 1px solid var(--glass-border);
        }

        td {
            padding: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            font-size: 0.95rem;
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--glass-border);
        }

        /* Action Links */
        .action-links a {
            color: #fff;
            text-decoration: none;
            font-size: 0.85rem;
            padding: 5px 10px;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.1);
            margin-right: 5px;
        }

        .action-links a:hover { background: rgba(255, 255, 255, 0.3); }
        .link-delete { color: #ffbaba !important; }

    </style>
</head>
<body>
    <div class="container">
        <h2>Daftar Barang</h2>

        <div class="top-nav">
            <div class="nav-buttons">
                <a href="input_barang.php" class="btn btn-add">Tambah Barang</a>
                <a href="menu.php" class="btn">Menu Utama</a>
                <a href="logout.php" class="btn btn-logout">Logout</a>
            </div>

            <div class="search-bar">
                <form action="" method="POST">
                    <input type="text" name="keyword" placeholder="Cari nama, brand..." autocomplete="off">
                    <button type="submit" name="cari">Cari</button>
                </form>
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Barang</th>
                        <th>Brand</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    while ($row = mysqli_fetch_assoc($barang)) :
                    ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['namabrg']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['brand']); ?></td>
                        <td><?php echo htmlspecialchars($row['kategori']); ?></td>
                        <td><?php echo $row['jumlah']; ?></td>
                        <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td>
                            <img src="../gambar/<?php echo $row['gambar']; ?>" alt="img">
                        </td>
                        <td class="action-links">
                            <a href="edit_barang.php?id=<?php echo $row['idbarang']; ?>">Edit</a>
                            <a href="hapus_barang.php?id=<?php echo $row['idbarang']; ?>" 
                               class="link-delete"
                               onclick="return confirm('Hapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php
                        $i++;
                    endwhile;
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>