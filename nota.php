<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Nomor transaksi tidak valid.");
}

$id = (int) $_GET['id'];

$query = mysqli_prepare($conn, "
    SELECT transaksi.*, pelanggan.nama, pelanggan.no_hp, pelanggan.alamat
    FROM transaksi
    JOIN pelanggan ON transaksi.pelanggan_id = pelanggan.id
    WHERE transaksi.id = ?
");

mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data transaksi tidak ditemukan.");
}

function aman($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota Laundry</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: #f1f3f5;
        }

        .nota {
            max-width: 650px;
            margin: 35px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        @media print {
            body {
                background: white;
            }

            .nota {
                margin: 0;
                max-width: 100%;
                box-shadow: none !important;
            }

            .tombol {
                display: none !important;
            }
        }
    </style>
</head>

<body>

<div class="nota shadow">

    <div class="text-center mb-4">
        <h3 class="fw-bold">CUCI MATA CUCI BAJU</h3>
        <p class="text-muted mb-0">Bukti Transaksi Laundry</p>
        <hr>
    </div>

    <p><strong>Nomor Transaksi:</strong> #<?= aman($data['id']); ?></p>
    <p><strong>Tanggal:</strong> <?= aman($data['tanggal_masuk']); ?></p>

    <hr>

    <h5>Data Pelanggan</h5>
    <p class="mb-1"><strong>Nama:</strong> <?= aman($data['nama']); ?></p>
    <p class="mb-1"><strong>No. HP:</strong> <?= aman($data['no_hp']); ?></p>
    <p><strong>Alamat:</strong> <?= aman($data['alamat']); ?></p>

    <hr>

    <h5>Detail Laundry</h5>

    <table class="table table-bordered">
        <tr>
            <th>Jenis Layanan</th>
            <td><?= aman($data['jenis_layanan']); ?></td>
        </tr>
        <tr>
            <th>Jumlah</th>
            <td><?= aman($data['jumlah']); ?> <?= aman($data['satuan']); ?></td>
        </tr>
        <tr>
            <th>Harga</th>
            <td>Rp <?= number_format((float)$data['harga'], 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <th>Total Pembayaran</th>
            <td class="fw-bold">
                Rp <?= number_format((float)$data['total_harga'], 0, ',', '.'); ?>
            </td>
        </tr>
        <tr>
            <th>Status</th>
            <td><?= aman($data['status']); ?></td>
        </tr>
    </table>

    <div class="text-center mt-4">
        <p>Terima kasih telah menggunakan jasa kami!</p>
        <p class="fw-bold">CUCI MATA CUCI BAJU</p>
    </div>

    <div class="tombol d-flex gap-2 justify-content-center mt-4">
        <button onclick="window.print()" class="btn btn-primary">
            Cetak Nota
        </button>

        <a href="transaksi.php" class="btn btn-secondary">
            Kembali
        </a>
    </div>

</div>

</body>
</html>