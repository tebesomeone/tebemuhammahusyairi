<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: /futsal_app/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Futsal - <?php echo $page_title ?? 'Dashboard'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar { min-height: 100vh; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .sidebar a { color: white; text-decoration: none; padding: 10px 20px; display: block; transition: 0.3s; }
        .sidebar a:hover { background: rgba(255,255,255,0.2); padding-left: 30px; }
        .content { padding: 20px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 p-0 sidebar">
            <div class="text-center p-3">
                <h4 class="text-white">Futsal App</h4>
                <hr class="bg-white">
                <small class="text-white">Welcome, <?php echo $_SESSION['nama_lengkap'] ?? 'User'; ?></small>
            </div>
            <nav>
                <!-- 🔥 PAKAI ABSOLUTE URL (dari root folder) 🔥 -->
                <a href="/futsal_app/pages/dashboard.php"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
                <a href="/futsal_app/pages/lapangan/index.php"><i class="fas fa-futbol me-2"></i> Data Lapangan</a>
                <a href="/futsal_app/pages/penyewaan/index.php"><i class="fas fa-calendar-check me-2"></i> Penyewaan</a>
                <a href="/futsal_app/pages/laporan.php"><i class="fas fa-chart-line me-2"></i> Laporan</a>
                <a href="/futsal_app/logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
            </nav>
        </div>
        <div class="col-md-10 content">