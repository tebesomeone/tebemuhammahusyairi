<?php
session_start();

if(!isset($_SESSION['username'])){
    header("location:login.php");
}

include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Futsal</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background-color:#f5f5f5;
        }

        .navbar{
            background-color:#198754;
        }

        .navbar-brand,
        .nav-link,
        .welcome{
            color:white !important;
        }

        .card{
            border-radius:15px;
        }

        .table{
            background:white;
        }

        .btn-custom{
            background:#198754;
            color:white;
        }

        .btn-custom:hover{
            background:#157347;
            color:white;
        }

    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand" href="#">
            Aplikasi Futsal
        </a>

        <div class="ms-auto">

            <span class="welcome me-3">
                Selamat Datang,
                <?php echo $_SESSION['username']; ?>
            </span>

            <a href="logout.php" class="btn btn-light btn-sm">
                Logout
            </a>

        </div>

    </div>
</nav>

<div class="container mt-5">

    <!-- Card -->
    <div class="card shadow p-4">

        <div class="d-flex justify-content-between mb-3">

            <h3>Data Lapangan Futsal</h3>

            <a href="tambah.php" class="btn btn-custom">
                + Tambah Data
            </a>

        </div>

        <!-- Table -->
        <table class="table table-bordered table-striped">

            <thead class="table-success">

                <tr>
                    <th>No</th>
                    <th>Nama Lapangan</th>
                    <th>Jenis</th>
                    <th>Harga</th>
                    <th>Jam Buka</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

            <?php

            $no = 1;

            $data = mysqli_query($conn,
            "SELECT * FROM lapangan");

            while($d = mysqli_fetch_array($data)){

            ?>

                <tr>

                    <td><?php echo $no++; ?></td>

                    <td>
                        <?php echo $d['nama_lapangan']; ?>
                    </td>

                    <td>
                        <?php echo $d['jenis_lapangan']; ?>
                    </td>

                    <td>
                        Rp <?php echo number_format($d['harga']); ?>
                    </td>

                    <td>
                        <?php echo $d['jam_buka']; ?>
                    </td>

                    <td>

                        <a href="edit.php?id=<?php echo $d['id']; ?>"
                        class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <a href="hapus.php?id=<?php echo $d['id']; ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin hapus data?')">
                            Hapus
                        </a>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>