<?php
include '../../config/database.php';  // ← cukup ini saja, tidak pakai header
// ... rest of code
$id = $_GET['id'];
$query = "DELETE FROM lapangan WHERE id_lapangan = $id";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Data berhasil dihapus!'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data!'); window.location='index.php';</script>";
}
?>