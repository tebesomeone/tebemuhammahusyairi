<?php
$page_title = 'Data Penyewaan';
include '../../includes/header.php';
include '../../config/database.php';

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Query dengan JOIN
$query = "SELECT p.*, l.nama_lapangan, l.harga_per_jam 
          FROM penyewaan p 
          LEFT JOIN lapangan l ON p.id_lapangan = l.id_lapangan 
          ORDER BY p.tanggal_sewa DESC, p.jam_mulai ASC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query error: " . mysqli_error($conn));
}
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Data Penyewaan Lapangan</h4>
        <a href="tambah.php" class="btn btn-success">+ Sewa Baru</a>
    </div>
    <div class="card-body">
        <?php if(mysqli_num_rows($result) == 0): ?>
            <div class="alert alert-info">Belum ada data penyewaan.</div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Kode Sewa</th>
                        <th>Tanggal</th>
                        <th>Lapangan</th>
                        <th>Penyewa</th>
                        <th>Jam</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['kode_sewa'] ?? '-'); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row['tanggal_sewa'])); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_lapangan'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_penyewa']); ?></td>
                        <td><?php echo $row['jam_mulai'] . ' - ' . $row['jam_selesai']; ?></td>
                        <td>Rp <?php echo number_format($row['total_harga'] ?? 0, 0, ',', '.'); ?></td>
                        <td>
                            <?php
                            $badge = 'secondary';
                            if($row['status_sewa'] == 'Booking') $badge = 'warning';
                            if($row['status_sewa'] == 'Selesai') $badge = 'success';
                            if($row['status_sewa'] == 'Batal') $badge = 'danger';
                            ?>
                            <span class="badge bg-<?php echo $badge; ?>"><?php echo $row['status_sewa']; ?></span>
                        </td>
                        <td>
                            <a href="edit.php?id=<?php echo $row['id_sewa']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="hapus.php?id=<?php echo $row['id_sewa']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>