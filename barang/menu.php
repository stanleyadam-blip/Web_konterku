<?php
session_start();
if (empty($_SESSION['username'])) {
    header("location:index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>:: Menu Utama ::</title>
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
            padding: 0;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--accent-purple), var(--accent-pink));
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .container {
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 3rem;
            width: 90%;
            max-width: 400px;
            text-align: center;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        h2 {
            color: white;
            letter-spacing: 2px;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        h5 {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 300;
            margin-bottom: 2rem;
        }

        .user-name {
            color: #fff;
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 4px;
        }

        .menu-grid {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 20px;
        }

        /* Modern Button Styling */
        .btn {
            display: block;
            padding: 12px 24px;
            border-radius: 12px;
            text-decoration: none;
            color: white;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 1px solid var(--glass-border);
            background: rgba(255, 255, 255, 0.05);
        }

        .btn:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .btn-primary {
            background: white;
            color: var(--accent-purple);
        }

        .btn-primary:hover {
            background: #f0f0f0;
            color: var(--accent-pink);
        }

        .btn-logout {
            margin-top: 10px;
            color: #ff4b2b;
            font-size: 0.9rem;
            border: none;
            background: transparent;
        }

        .btn-logout:hover {
            color: #ff416c;
            background: rgba(255, 75, 43, 0.1);
        }

        lottie-player {
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>WELCOME</h2>
        <h5>Logged in as: <span class="user-name"><?php echo $_SESSION['username']; ?></span></h5>

        <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
        <lottie-player 
            src="https://assets9.lottiefiles.com/packages/lf20_1pxqjqps.json"
            background="transparent" 
            speed="1"
            style="width: 200px; height: 200px;" 
            loop 
            autoplay>
        </lottie-player>

        <div class="menu-grid">
            <a href="form_barang.php" class="btn btn-primary">Tambah Barang</a>
            <a href="tampil_barang.php" class="btn">Tampil Barang</a>
            <a href="logout.php" class="btn btn-logout">Sign Out</a>
        </div>
    </div>
</body>
</html>