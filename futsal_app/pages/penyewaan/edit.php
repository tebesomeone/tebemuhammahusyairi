<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$page_title = 'Edit Penyewaan';
include '../../includes/header.php';
include '../../config/database.php';

$id = $_GET['id'];
$query = "SELECT * FROM penyewaan WHERE id_sewa = $id";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
    exit();
}

// Ambil data lapangan
$query_lapangan = "SELECT * FROM lapangan ORDER BY nama_lapangan";
$result_lapangan = mysqli_query($conn, $query_lapangan);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status_sewa = mysqli_real_escape_string($conn, $_POST['status_sewa']);
    
    $update = "UPDATE penyewaan SET status_sewa='$status_sewa' WHERE id_sewa=$id";
    
    if (mysqli_query($conn, $update)) {
        echo "<script>alert('Status penyewaan berhasil diupdate!'); window.location='index.php';</script>";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<div class="card">
    <div class="card-header">
        <h4>Edit Penyewaan</h4>
    </div>
    <div class="card-body">
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Kode Sewa</label>
                    <input type="text" class="form-control" value="<?php echo $data['kode_sewa']; ?>" disabled>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Nama Penyewa</label>
                    <input type="text" class="form-control" value="<?php echo $data['nama_penyewa']; ?>" disabled>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Lapangan</label>
                    <?php
                    $nama_lapangan = '';
                    $query_nama = mysqli_query($conn, "SELECT nama_lapangan FROM lapangan WHERE id_lapangan = " . $data['id_lapangan']);
                    if($query_nama && mysqli_num_rows($query_nama) > 0) {
                        $lap_data = mysqli_fetch_assoc($query_nama);
                        $nama_lapangan = $lap_data['nama_lapangan'];
                    }
                    ?>
                    <input type="text" class="form-control" value="<?php echo $nama_lapangan; ?>" disabled>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Tanggal Sewa</label>
                    <input type="text" class="form-control" value="<?php echo date('d/m/Y', strtotime($data['tanggal_sewa'])); ?>" disabled>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Status Sewa</label>
                    <select name="status_sewa" class="form-control">
                        <option value="Booking" <?php echo $data['status_sewa'] == 'Booking' ? 'selected' : ''; ?>>Booking</option>
                        <option value="Sedang Bermain" <?php echo $data['status_sewa'] == 'Sedang Bermain' ? 'selected' : ''; ?>>Sedang Bermain</option>
                        <option value="Selesai" <?php echo $data['status_sewa'] == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                        <option value="Batal" <?php echo $data['status_sewa'] == 'Batal' ? 'selected' : ''; ?>>Batal</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Total Harga</label>
                    <input type="text" class="form-control" value="Rp <?php echo number_format($data['total_harga'], 0, ',', '.'); ?>" disabled>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update Status</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>