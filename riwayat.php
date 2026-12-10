<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// Mengambil seluruh riwayat transaksi
$data = mysqli_query($conn, "
    SELECT transaksi.*, pelanggan.nama, pelanggan.no_hp
    FROM transaksi
    INNER JOIN pelanggan
    ON transaksi.pelanggan_id = pelanggan.id
    ORDER BY transaksi.id DESC
");

if (!$data) {
    die("Gagal mengambil riwayat transaksi: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Transaksi - Cuci Mata Cuci Baju</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand fw-bold">
            CUCI MATA CUCI BAJU
        </span>

        <a href="dashboard.php" class="btn btn-light btn-sm">
            Kembali ke Dashboard
        </a>
    </div>
</nav>

<div class="container py-4">

    <h3 class="fw-bold">Riwayat Transaksi</h3>
    <p class="text-muted">
        Daftar seluruh transaksi laundry yang pernah dibuat.
    </p>

    <div class="card shadow-sm p-4">

        <div class="table-responsive">

            <table class="table table-bordered table-striped align-middle">

                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>ID Transaksi</th>
                        <th>Tanggal</th>
                        <th>Nama Pelanggan</th>
                        <th>No. HP</th>
                        <th>Layanan</th>
                        <th>Berat</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Nota</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (mysqli_num_rows($data) > 0): ?>

                    <?php $no = 1; ?>

                    <?php while ($row = mysqli_fetch_assoc($data)): ?>

                        <tr>
                            <td><?= $no++; ?></td>

                            <td>#<?= (int)$row['id']; ?></td>

                            <td>
                                <?= htmlspecialchars($row['tanggal_masuk'] ?? '-'); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['nama']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['no_hp']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['jenis_layanan']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['jumlah']); ?>
                                <?= htmlspecialchars($row['satuan']); ?>
                            </td>

                            <td>
                                Rp<?= number_format(
                                    (float)$row['total_harga'],
                                    0, ',', '.'
                                ); ?>
                            </td>

                            <td>
                                <?php
                                $warna = 'secondary';

                                if ($row['status'] == 'Diproses') {
                                    $warna = 'warning';
                                } elseif ($row['status'] == 'Selesai') {
                                    $warna = 'info';
                                } elseif ($row['status'] == 'Diambil') {
                                    $warna = 'success';
                                }
                                ?>

                                <span class="badge bg-<?= $warna; ?>">
                                    <?= htmlspecialchars($row['status']); ?>
                                </span>
                            </td>

                            <td>
                                <a href="nota.php?id=<?= (int)$row['id']; ?>"
                                   class="btn btn-primary btn-sm"
                                   target="_blank">
                                    Cetak Nota
                                </a>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="10" class="text-center">
                            Belum ada riwayat transaksi.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>
    </div>

    <div class="text-center text-muted mt-4">
        <small>© 2026 CUCI MATA CUCI BAJU</small>
    </div>

</div>

</body>
</html>