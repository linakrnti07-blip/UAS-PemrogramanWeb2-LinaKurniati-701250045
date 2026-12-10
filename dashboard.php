<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// Menghitung total pelanggan
$pelanggan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pelanggan");
$totalPelanggan = mysqli_fetch_assoc($pelanggan)['total'];

// Menghitung total transaksi
$transaksi = mysqli_query($conn, "SELECT COUNT(*) AS total FROM transaksi");
$totalTransaksi = mysqli_fetch_assoc($transaksi)['total'];

// Menghitung laundry yang sedang diproses
$proses = mysqli_query($conn, "SELECT COUNT(*) AS total FROM transaksi WHERE status='Diproses'");
$totalProses = mysqli_fetch_assoc($proses)['total'];

// Menghitung laundry yang selesai
$selesai = mysqli_query($conn, "SELECT COUNT(*) AS total FROM transaksi WHERE status='Selesai'");
$totalSelesai = mysqli_fetch_assoc($selesai)['total'];

// Menghitung laundry yang sudah diambil
$diambil = mysqli_query($conn, "SELECT COUNT(*) AS total FROM transaksi WHERE status='Diambil'");
$totalDiambil = mysqli_fetch_assoc($diambil)['total'];

// Menghitung total pendapatan dari transaksi selesai dan diambil
$pendapatan = mysqli_query($conn, "
    SELECT COALESCE(SUM(total_harga), 0) AS total
    FROM transaksi
    WHERE status IN ('Selesai', 'Diambil')
");

$totalPendapatan = mysqli_fetch_assoc($pendapatan)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - Cuci Mata Cuci Baju</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand fw-bold">CUCI MATA CUCI BAJU</span>
        <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container py-4">

    <h3 class="fw-bold">Dashboard Admin</h3>

    <p>Selamat datang,
        <?= htmlspecialchars($_SESSION['admin']); ?>!
    </p>

    <div class="row g-3 mt-3">

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Total Pelanggan</h6>
                <h2 class="text-primary"><?= $totalPelanggan; ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Total Transaksi</h6>
                <h2 class="text-success"><?= $totalTransaksi; ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Sedang Diproses</h6>
                <h2 class="text-warning"><?= $totalProses; ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Laundry Selesai</h6>
                <h2 class="text-info"><?= $totalSelesai; ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Laundry Sudah Diambil</h6>
                <h2 class="text-danger"><?= $totalDiambil; ?></h2>
            </div>
        </div>

        <!-- Fitur baru: Ringkasan Pendapatan -->
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Total Pendapatan</h6>
                <h2 class="text-success">
                    Rp <?= number_format($totalPendapatan, 0, ',', '.'); ?>
                </h2>
                <small class="text-muted">
                    Dari laundry selesai dan sudah diambil
                </small>
            </div>
        </div>

    </div>

    <div class="card shadow-sm p-4 mt-4">
        <h5 class="fw-bold">Menu Pengelolaan Laundry</h5>
        <p class="text-muted">Pilih menu yang ingin dibuka.</p>

        <div class="d-flex flex-wrap gap-2">

            <a href="pelanggan.php" class="btn btn-primary">
                Data Pelanggan
            </a>

            <a href="transaksi.php" class="btn btn-success">
                Transaksi Laundry
            </a>

            <a href="proses.php" class="btn btn-warning">
                Proses Laundry
            </a>

            <a href="riwayat.php" class="btn btn-info">
                Riwayat Transaksi
            </a>

        </div>
    </div>

    <div class="text-center mt-4 text-muted">
        <small>© 2026 CUCI MATA CUCI BAJU - Sistem Informasi Laundry</small>
    </div>

</div>

</body>
</html>