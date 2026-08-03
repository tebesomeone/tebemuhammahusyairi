<?php
$page_title = 'Laporan';
include '../includes/header.php';
include '../config/database.php';

// Set default tanggal
$tgl_awal = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('Y-m-01');
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-d');

// Query dengan validasi
$query = "SELECT p.*, l.nama_lapangan, l.jenis, u.nama_lengkap as operator 
          FROM penyewaan p 
          JOIN lapangan l ON p.id_lapangan = l.id_lapangan 
          LEFT JOIN users u ON p.id_user = u.id_user
          WHERE p.tanggal_sewa BETWEEN '$tgl_awal' AND '$tgl_akhir' 
          ORDER BY p.tanggal_sewa DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query error: " . mysqli_error($conn));
}

// Hitung total
$query_total = mysqli_query($conn, "SELECT COALESCE(SUM(total_harga), 0) as total FROM penyewaan WHERE tanggal_sewa BETWEEN '$tgl_awal' AND '$tgl_akhir'");
$hasil_total = mysqli_fetch_assoc($query_total);
$total = $hasil_total['total'] ?? 0;
?>

<div class="card">
    <div class="card-header">
        <h4>Laporan Penyewaan</h4>
    </div>
    <div class="card-body">
        <form method="GET" class="row mb-4">
            <div class="col-md-4">
                <label>Tanggal Awal</label>
                <input type="date" name="tgl_awal" class="form-control" value="<?php echo $tgl_awal; ?>">
            </div>
            <div class="col-md-4">
                <label>Tanggal Akhir</label>
                <input type="date" name="tgl_akhir" class="form-control" value="<?php echo $tgl_akhir; ?>">
            </div>
            <div class="col-md-4">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary d-block">Filter</button>
            </div>
        </form>
        
        <h5>Periode: <?php echo date('d/m/Y', strtotime($tgl_awal)); ?> - <?php echo date('d/m/Y', strtotime($tgl_akhir)); ?></h5>
        <h5 class="text-success">Total Pendapatan: Rp <?php echo number_format($total, 0, ',', '.'); ?></h5>
        
        <?php if(mysqli_num_rows($result) == 0): ?>
            <div class="alert alert-warning mt-3">Tidak ada data penyewaan pada periode ini.</div>
        <?php else: ?>
        <div class="table-responsive mt-3">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Kode Sewa</th>
                        <th>Tanggal</th>
                        <th>Lapangan</th>
                        <th>Penyewa</th>
                        <th>Jam</th>
                        <th>Total Jam</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['kode_sewa']); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row['tanggal_sewa'])); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_lapangan']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_penyewa']); ?></td>
                        <td><?php echo $row['jam_mulai'] . ' - ' . $row['jam_selesai']; ?></td>
                        <td><?php echo $row['total_jam']; ?> jam</td>
                        <td>Rp <?php echo number_format($row['total_harga'] ?? 0, 0, ',', '.'); ?></td>
                        <td><?php echo $row['status_sewa']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
        
        <button onclick="window.print()" class="btn btn-secondary mt-3">Cetak Laporan</button>
    </div>
</div>

<?php include '../includes/footer.php'; ?>