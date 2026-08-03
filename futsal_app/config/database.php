<?php
// 🔴 TAMBAHKAN 3 BARIS INI DI PALING ATAS FILE 🔴
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'db_futsal';

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>