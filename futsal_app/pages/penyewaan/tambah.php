<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$page_title = 'Tambah Penyewaan';
include '../../includes/header.php';
include '../../config/database.php';

// Ambil data lapangan untuk dropdown
$query_lapangan = "SELECT * FROM lapangan WHERE status = 'Tersedia' ORDER BY nama_lapangan";
$result_lapangan = mysqli_query($conn, $query_lapangan);

if (!$result_lapangan) {
    die("Query lapangan error: " . mysqli_error($conn));
}

// Proses simpan data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_lapangan = mysqli_real_escape_string($conn, $_POST['id_lapangan']);
    $nama_penyewa = mysqli_real_escape_string($conn, $_POST['nama_penyewa']);
    $no_telepon = mysqli_real_escape_string($conn, $_POST['no_telepon']);
    $tanggal_sewa = mysqli_real_escape_string($conn, $_POST['tanggal_sewa']);
    $jam_mulai = mysqli_real_escape_string($conn, $_POST['jam_mulai']);
    $jam_selesai = mysqli_real_escape_string($conn, $_POST['jam_selesai']);
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
    
    // Ambil harga per jam dari tabel lapangan
    $query_harga = mysqli_query($conn, "SELECT harga_per_jam FROM lapangan WHERE id_lapangan = '$id_lapangan'");
    $harga_data = mysqli_fetch_assoc($query_harga);
    $harga_per_jam = $harga_data['harga_per_jam'];
    
    // Hitung total jam
    $time1 = new DateTime($jam_mulai);
    $time2 = new DateTime($jam_selesai);
    $interval = $time1->diff($time2);
    $total_jam = $interval->h;
    $total_harga = $total_jam * $harga_per_jam;
    
    // Generate kode sewa unik
    $kode_sewa = "SW" . date('Ymd') . rand(100, 999);
    
    $query = "INSERT INTO penyewaan (kode_sewa, id_lapangan, id_user, nama_penyewa, no_telepon, 
              tanggal_sewa, jam_mulai, jam_selesai, total_jam, total_harga, status_sewa, catatan) 
              VALUES ('$kode_sewa', '$id_lapangan', '{$_SESSION['id_user']}', '$nama_penyewa', 
              '$no_telepon', '$tanggal_sewa', '$jam_mulai', '$jam_selesai', '$total_jam', 
              '$total_harga', 'Booking', '$catatan')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Penyewaan berhasil ditambahkan! Kode Sewa: $kode_sewa'); window.location='index.php';</script>";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<div class="card">
    <div class="card-header">
        <h4>Tambah Penyewaan Baru</h4>
    </div>
    <div class="card-body">
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Pilih Lapangan</label>
                    <select name="id_lapangan" class="form-control" required>
                        <option value="">-- Pilih Lapangan --</option>
                        <?php while($lap = mysqli_fetch_assoc($result_lapangan)): ?>
                        <option value="<?php echo $lap['id_lapangan']; ?>">
                            <?php echo $lap['nama_lapangan']; ?> - Rp <?php echo number_format($lap['harga_per_jam'], 0, ',', '.'); ?>/jam
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Nama Penyewa</label>
                    <input type="text" name="nama_penyewa" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>No Telepon</label>
                    <input type="text" name="no_telepon" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Tanggal Sewa</label>
                    <input type="date" name="tanggal_sewa" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label>Jam Mulai</label>
                    <select name="jam_mulai" class="form-control" required>
                        <option value="08:00">08:00</option>
                        <option value="09:00">09:00</option>
                        <option value="10:00">10:00</option>
                        <option value="11:00">11:00</option>
                        <option value="12:00">12:00</option>
                        <option value="13:00">13:00</option>
                        <option value="14:00">14:00</option>
                        <option value="15:00">15:00</option>
                        <option value="16:00">16:00</option>
                        <option value="17:00">17:00</option>
                        <option value="18:00">18:00</option>
                        <option value="19:00">19:00</option>
                        <option value="20:00">20:00</option>
                        <option value="21:00">21:00</option>
                        <option value="22:00">22:00</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label>Jam Selesai</label>
                    <select name="jam_selesai" class="form-control" required>
                        <option value="09:00">09:00</option>
                        <option value="10:00">10:00</option>
                        <option value="11:00">11:00</option>
                        <option value="12:00">12:00</option>
                        <option value="13:00">13:00</option>
                        <option value="14:00">14:00</option>
                        <option value="15:00">15:00</option>
                        <option value="16:00">16:00</option>
                        <option value="17:00">17:00</option>
                        <option value="18:00">18:00</option>
                        <option value="19:00">19:00</option>
                        <option value="20:00">20:00</option>
                        <option value="21:00">21:00</option>
                        <option value="22:00">22:00</option>
                        <option value="23:00">23:00</option>
                    </select>
                </div>
                <div class="col-12 mb-3">
                    <label>Catatan (opsional)</label>
                    <textarea name="catatan" class="form-control" rows="2" placeholder="Contoh: Pakai sepatu sendiri, dll"></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>