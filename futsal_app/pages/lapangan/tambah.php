<?php
$page_title = 'Tambah Lapangan';
include '../../includes/header.php';
include '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = mysqli_real_escape_string($conn, $_POST['kode_lapangan']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lapangan']);
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga_per_jam']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $ukuran = mysqli_real_escape_string($conn, $_POST['ukuran']);
    $fasilitas = mysqli_real_escape_string($conn, $_POST['fasilitas']);
    
    $query = "INSERT INTO lapangan (kode_lapangan, nama_lapangan, jenis, harga_per_jam, status, ukuran, fasilitas) 
              VALUES ('$kode', '$nama', '$jenis', '$harga', '$status', '$ukuran', '$fasilitas')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='index.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<div class="card">
    <div class="card-header">
        <h4>Tambah Lapangan Baru</h4>
    </div>
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Kode Lapangan</label>
                    <input type="text" name="kode_lapangan" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Nama Lapangan</label>
                    <input type="text" name="nama_lapangan" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Jenis Lapangan</label>
                    <select name="jenis" class="form-control">
                        <option value="Sintetis">Sintetis</option>
                        <option value="Vinyl">Vinyl</option>
                        <option value="Rumput">Rumput</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Harga per Jam</label>
                    <input type="number" name="harga_per_jam" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Ukuran Lapangan</label>
                    <input type="text" name="ukuran" class="form-control" placeholder="Contoh: 20x40 m">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="Tersedia">Tersedia</option>
                        <option value="Maintenance">Maintenance</option>
                    </select>
                </div>
                <div class="col-12 mb-3">
                    <label>Fasilitas</label>
                    <textarea name="fasilitas" class="form-control" rows="3" placeholder="Lampu, Ruang ganti, Kantin, dll"></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>