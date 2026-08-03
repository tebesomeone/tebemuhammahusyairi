<?php
$page_title = 'Edit Lapangan';
include '../../includes/header.php';
include '../../config/database.php';
$id = $_GET['id'];
$query = "SELECT * FROM lapangan WHERE id_lapangan = $id";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = mysqli_real_escape_string($conn, $_POST['kode_lapangan']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lapangan']);
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga_per_jam']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $update = "UPDATE lapangan SET 
                kode_lapangan='$kode', 
                nama_lapangan='$nama', 
                jenis='$jenis', 
                harga_per_jam='$harga', 
                status='$status' 
                WHERE id_lapangan=$id";
    
    if (mysqli_query($conn, $update)) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
    }
}
?>

<div class="card">
    <div class="card-header">
        <h4>Edit Lapangan</h4>
    </div>
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Kode Lapangan</label>
                    <input type="text" name="kode_lapangan" value="<?php echo $data['kode_lapangan']; ?>" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Nama Lapangan</label>
                    <input type="text" name="nama_lapangan" value="<?php echo $data['nama_lapangan']; ?>" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Jenis Lapangan</label>
                    <select name="jenis" class="form-control">
                        <option <?php echo $data['jenis'] == 'Sintetis' ? 'selected' : ''; ?>>Sintetis</option>
                        <option <?php echo $data['jenis'] == 'Vinyl' ? 'selected' : ''; ?>>Vinyl</option>
                        <option <?php echo $data['jenis'] == 'Rumput' ? 'selected' : ''; ?>>Rumput</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Harga per Jam</label>
                    <input type="number" name="harga_per_jam" value="<?php echo $data['harga_per_jam']; ?>" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option <?php echo $data['status'] == 'Tersedia' ? 'selected' : ''; ?>>Tersedia</option>
                        <option <?php echo $data['status'] == 'Maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                        <option <?php echo $data['status'] == 'Booked' ? 'selected' : ''; ?>>Booked</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>