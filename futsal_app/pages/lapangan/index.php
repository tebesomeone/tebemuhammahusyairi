<?php
$page_title = 'Data Lapangan';
include '../../includes/header.php';
include '../../config/database.php';
// Search
$search = isset($_GET['search']) ? $_GET['search'] : '';
$query = "SELECT * FROM lapangan WHERE nama_lapangan LIKE '%$search%' OR kode_lapangan LIKE '%$search%' ORDER BY kode_lapangan ASC";
$result = mysqli_query($conn, $query);
?>

<div class="card">
    <div class="card-header">
        <h4>Data Lapangan Futsal</h4>
        <a href="tambah.php" class="btn btn-success float-end">+ Tambah Lapangan</a>
    </div>
    <div class="card-body">
        <form method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari lapangan..." value="<?php echo $search; ?>">
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>
        </form>
        
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Lapangan</th>
                    <th>Jenis</th>
                    <th>Harga/Jam</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['kode_lapangan']; ?></td>
                    <td><?php echo $row['nama_lapangan']; ?></td>
                    <td><?php echo $row['jenis']; ?></td>
                    <td>Rp <?php echo number_format($row['harga_per_jam'], 0, ',', '.'); ?></td>
                    <td>
                        <span class="badge bg-<?php echo $row['status'] == 'Tersedia' ? 'success' : ($row['status'] == 'Maintenance' ? 'danger' : 'warning'); ?>">
                            <?php echo $row['status']; ?>
                        </span>
                    </td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['id_lapangan']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus.php?id=<?php echo $row['id_lapangan']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>