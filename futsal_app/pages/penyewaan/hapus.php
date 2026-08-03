<?php
include '../../config/database.php';

$id = $_GET['id'];
$query = "DELETE FROM penyewaan WHERE id_sewa = $id";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Data penyewaan berhasil dihapus!'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data: " . mysqli_error($conn) . "'); window.location='index.php';</script>";
}
?>