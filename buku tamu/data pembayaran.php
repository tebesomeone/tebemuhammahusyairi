<?php
// koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_pembayaran";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// tambah data pembayaran
if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama'];
    $kelas  = $_POST['kelas'];
    $jumlah = $_POST['jumlah'];

    $sql = "INSERT INTO pembayaran(nama, kelas, jumlah)
            VALUES('$nama', '$kelas', '$jumlah')";

    mysqli_query($conn, $sql);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pembayaran</title>
    <style>
        body{
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }

        .container{
            width: 700px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px #ccc;
        }

        h2{
            text-align: center;
            color: darkblue;
        }

        input{
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }

        button{
            background: darkblue;
            color: white;
            padding: 10px 20px;
            border: none;
            margin-top: 10px;
            cursor: pointer;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td{
            border: 1px solid #ddd;
        }

        th{
            background: darkblue;
            color: white;
            padding: 10px;
        }

        td{
            padding: 10px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Data Pembayaran Siswa</h2>

    <form method="POST">
        <input type="text" name="nama" placeholder="Nama Siswa" required>

        <input type="text" name="kelas" placeholder="Kelas" required>

        <input type="number" name="jumlah" placeholder="Jumlah Pembayaran" required>

        <button type="submit" name="simpan">Simpan</button>
    </form>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Jumlah</th>
        </tr>

        <?php
        $data = mysqli_query($conn, "SELECT * FROM pembayaran");

        $no = 1;

        while($row = mysqli_fetch_assoc($data)){
        ?>

        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['kelas']; ?></td>
            <td>Rp <?= number_format($row['jumlah']); ?></td>
        </tr>

        <?php } ?>

    </table>
</div>

</body>
</html>