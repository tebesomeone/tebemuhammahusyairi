<?php
$page_title = 'Dashboard';
include '../includes/header.php';
include '../config/database.php';

// Count statistics
$total_lapangan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM lapangan"))['total'];
$total_booking = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM penyewaan WHERE status_sewa = 'Booking'"))['total'];
$query_pendapatan = mysqli_query($conn, "SELECT SUM(total_harga) as total FROM penyewaan WHERE status_sewa = 'Selesai'");
$hasil_pendapatan = mysqli_fetch_assoc($query_pendapatan);
$total_pendapatan = $hasil_pendapatan['total'] ?? 0;  // Jika NULL, jadi 0
$total_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE level != 'admin'"))['total'];
?>

<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Lapangan</h5>
                <h2>Rp <?php echo number_format($total_pendapatan ?? 0, 0, ',', '.'); ?></h2>
                <small>Lapangan tersedia</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Booking Aktif</h5>
                <h2><?php echo $total_booking; ?></h2>
                <small>Menunggu konfirmasi</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Total Pendapatan</h5>
                <h2>Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></h2>
                <small>Bulan ini</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Total User</h5>
                <h2><?php echo $total_user; ?></h2>
                <small>Terdaftar</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Transaksi Terbaru</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Kode Sewa</th>
                            <th>Nama Penyewa</th>
                            <th>Lapangan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT p.*, l.nama_lapangan FROM penyewaan p 
                                 JOIN lapangan l ON p.id_lapangan = l.id_lapangan 
                                 ORDER BY p.created_at DESC LIMIT 5";
                        $result = mysqli_query($conn, $query);
                        while($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr>
                            <td><?php echo $row['kode_sewa']; ?></td>
                            <td><?php echo $row['nama_penyewa']; ?></td>
                            <td><?php echo $row['nama_lapangan']; ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row['tanggal_sewa'])); ?></td>
                            <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Status Lapangan</h5>
            </div>
            <div class="card-body">
                <?php
                $lapangan = mysqli_query($conn, "SELECT nama_lapangan, status FROM lapangan");
                while($lap = mysqli_fetch_assoc($lapangan)):
                ?>
                <div class="mb-2">
                    <strong><?php echo $lap['nama_lapangan']; ?></strong>
                    <span class="badge bg-<?php echo $lap['status'] == 'Tersedia' ? 'success' : 'danger'; ?> float-end">
                        <?php echo $lap['status']; ?>
                    </span>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>