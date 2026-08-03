<?php
$title = "Website Saya";
$year = date("Y");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
        }

        header {
            display: flex;
            justify-content: space-between;
            padding: 20px 50px;
            background: rgba(0,0,0,0.2);
            backdrop-filter: blur(10px);
        }

        header h1 {
            font-weight: 700;
        }

        nav a {
            color: white;
            margin-left: 20px;
            text-decoration: none;
            transition: 0.3s;
        }

        nav a:hover {
            opacity: 0.7;
        }

        .hero {
            height: 90vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .hero h2 {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .hero p {
            max-width: 600px;
            margin-bottom: 30px;
        }

        .btn {
            padding: 12px 25px;
            background: #fff;
            color: #764ba2;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn:hover {
            background: #ddd;
        }

        .card-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            padding: 50px;
            flex-wrap: wrap;
        }

        .card {
            background: white;
            color: #333;
            padding: 20px;
            border-radius: 15px;
            width: 250px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-10px);
        }

        footer {
            text-align: center;
            padding: 20px;
            background: rgba(0,0,0,0.3);
            margin-top: 30px;
        }

        @media(max-width: 768px){
            .hero h2 {
                font-size: 32px;
            }
        }
    </style>
</head>
<body>

<header>
    <h1><?= $title ?></h1>
    <nav>
        <a href="#">Home</a>
        <a href="#">Tentang</a>
        <a href="#">Kontak</a>
    </nav>
</header>

<section class="hero">
    <h2>Selamat Datang 👋</h2>
    <p>Ini adalah halaman utama website sederhana menggunakan PHP dengan desain modern dan responsif.</p>
    <a href="#" class="btn">Mulai Sekarang</a>
</section>

<section class="card-container">
    <div class="card">
        <h3>Fitur 1</h3>
        <p>Desain modern dan minimalis.</p>
    </div>
    <div class="card">
        <h3>Fitur 2</h3>
        <p>Responsive di semua perangkat.</p>
    </div>
    <div class="card">
        <h3>Fitur 3</h3>
        <p>Mudah dikembangkan.</p>
    </div>
</section>

<footer>
    <p>&copy; <?= $year ?> <?= $title ?>. All rights reserved.</p>
</footer>

</body>
</html>