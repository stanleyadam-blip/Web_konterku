<?php 
if(isset($_GET['pesan'])){ 
    if($_GET['pesan'] == "gagal"){
        echo "<script>alert('Silahkan Masukkan username dan password dengan benar');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventory</title>

    <!-- BOX ICONS -->
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css" rel="stylesheet">

    <!-- LOTTIE ANIMATION -->
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            height: 100vh;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #d8c4ff, #b39ddb, #a18cd1);
            background-size: 200% 200%;
            animation: gradientMove 6s ease infinite;
            overflow: hidden;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .form {
            position: relative;
            width: 900px;
            height: 500px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            box-shadow: 0 12px 30px rgba(100, 60, 150, 0.3);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 40px;
            backdrop-filter: blur(6px);
        }

        .form__img {
            flex: 1;
        }

        .form__content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .form__title {
            font-size: 2.4rem;
            font-weight: 600;
            color: #4b0082;
            margin-bottom: 25px;
        }

        .form__div {
            width: 80%;
            margin-bottom: 20px;
            position: relative;
        }

        .form__icon {
            position: absolute;
            top: 12px;
            left: 10px;
            color: #7b61ff;
            font-size: 20px;
        }

        .form__input {
            width: 100%;
            padding: 12px 12px 12px 40px;
            border: 2px solid #e0d4ff;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            transition: all 0.3s ease;
            background-color: #faf8ff;
        }

        .form__input:focus {
            border-color: #7e57c2;
            box-shadow: 0 0 8px rgba(126, 87, 194, 0.3);
        }

        .form__label {
            position: absolute;
            top: -22px;
            left: 40px;
            font-size: 14px;
            color: #6c5ce7;
        }

        .form__button {
            width: 80%;
            padding: 12px;
            background: linear-gradient(135deg, #8e24aa, #7e57c2);
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(126, 87, 194, 0.4);
        }

        .form__button:hover {
            background: linear-gradient(135deg, #7b61ff, #9575cd);
            transform: scale(1.03);
            box-shadow: 0 6px 16px rgba(123, 97, 255, 0.5);
        }

        /* Soft floating shapes */
        .shape, .shape2 {
            position: absolute;
            border-radius: 50%;
            z-index: -1;
            opacity: 0.5;
            filter: blur(40px);
        }

        .shape {
            width: 300px;
            height: 300px;
            background: #d1b3ff;
            top: -80px;
            right: -100px;
        }

        .shape2 {
            width: 250px;
            height: 250px;
            background: #b388ff;
            bottom: -80px;
            left: -100px;
        }

        @media screen and (max-width: 768px) {
            .form {
                flex-direction: column;
                width: 90%;
                height: auto;
                text-align: center;
            }
            .form__img {
                width: 280px;
            }
        }
    </style>
</head>
<body>

    <div class="form">
        <div class="shape"></div>
        <div class="shape2"></div>

        <lottie-player class="form__img"
            src="https://assets9.lottiefiles.com/packages/lf20_xlmz9xwm.json"
            background="transparent" speed="1"
            style="width: 400px;" loop autoplay>
        </lottie-player>

        <form id="login" method="post" name="login" action="login_proses.php" class="form__content">
            <h1 class="form__title">Welcome Back!</h1>

            <div class="form__div">
                <div class="form__icon">
                    <i class='bx bx-user-circle'></i>
                </div>
                <label for="username" class="form__label">Username</label>
                <input name="username" type="text" class="form__input" id="username" required>
            </div>

            <div class="form__div">
                <div class="form__icon">
                    <i class='bx bx-lock'></i>
                </div>
                <label for="password" class="form__label">Password</label>
                <input name="password" type="password" class="form__input" id="password" required>
            </div>

            <div class="form__div">
                <input name="login" type="submit" class="form__button" value="Login">
            </div>
        </form>
    </div>

</body>
</html>
