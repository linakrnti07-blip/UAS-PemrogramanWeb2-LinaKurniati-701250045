<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$pesan = "";
$tanggal_awal = $_GET['tanggal_awal'] ?? "";
$tanggal_akhir = $_GET['tanggal_akhir'] ?? "";

// Validasi format tanggal
function tanggalValid($tanggal) {
    if ($tanggal === "") {
        return true;
    }

    $format = DateTime::createFromFormat('Y-m-d', $tanggal);

    return $format && $format->format('Y-m-d') === $tanggal;
}

if (!tanggalValid($tanggal_awal) || !tanggalValid($tanggal_akhir)) {
    $pesan = "Format tanggal tidak valid.";
    $tanggal_awal = "";
    $tanggal_akhir = "";
} elseif (
    $tanggal_awal !== "" &&
    $tanggal_akhir !== "" &&
    $tanggal_awal > $tanggal_akhir
) {
    $pesan = "Tanggal awal tidak boleh melebihi tanggal akhir.";
}

// Query riwayat transaksi
$sql = "
    SELECT transaksi.*, pelanggan.nama, pelanggan.no_hp
    FROM transaksi
    INNER JOIN pelanggan
    ON transaksi.pelanggan_id = pelanggan.id
";

$kondisi = [];
$parameter = [];
$tipe = "";

if ($tanggal_awal !== "") {
    $kondisi[] = "DATE(transaksi.tanggal_masuk) >= ?";
    $parameter[] = $tanggal_awal;
    $tipe .= "s";
}

if ($tanggal_akhir !== "") {
    $kondisi[] = "DATE(transaksi.tanggal_masuk) <= ?";
    $parameter[] = $tanggal_akhir;
    $tipe .= "s";
}

if ($pesan === "" && count($kondisi) > 0) {
    $sql .= " WHERE " . implode(" AND ", $kondisi);
}

$sql .= " ORDER BY transaksi.id DESC";

if ($pesan !== "") {
    $data = false;
} elseif (count($parameter) > 0) {
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, $tipe, ...$parameter);
        mysqli_stmt_execute($stmt);
        $data = mysqli_stmt_get_result($stmt);
    } else {
        die("Gagal menyiapkan pencarian: " . mysqli_error($conn));
    }
} else {
    $data = mysqli_query($conn, $sql);
}

if ($pesan === "" && !$data) {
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

    <link rel="stylesheet" href="style.css">
</head>

<body>

<nav class="navbar navbar-dark">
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

    <!-- FILTER TANGGAL -->
    <div class="card shadow-sm p-4 mb-4">

        <h5 class="fw-bold mb-3">Filter Riwayat Berdasarkan Tanggal</h5>

        <?php if ($pesan !== ""): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($pesan); ?>
            </div>
        <?php endif; ?>

        <form method="GET" class="row g-3">

            <div class="col-md-5">
                <label class="form-label">Tanggal Awal</label>

                <input type="date"
                       name="tanggal_awal"
                       class="form-control"
                       value="<?= htmlspecialchars($tanggal_awal); ?>">
            </div>

            <div class="col-md-5">
                <label class="form-label">Tanggal Akhir</label>

                <input type="date"
                       name="tanggal_akhir"
                       class="form-control"
                       value="<?= htmlspecialchars($tanggal_akhir); ?>">
            </div>

            <div class="col-md-2 d-flex align-items-end gap-2">

                <button type="submit" class="btn btn-primary w-100">
                    Filter
                </button>

            </div>

            <div class="col-12">
                <a href="riwayat.php" class="btn btn-secondary btn-sm">
                    Reset Filter
                </a>
            </div>

        </form>
    </div>

    <!-- TABEL RIWAYAT -->
    <div class="card shadow-sm p-4">

        <h5 class="fw-bold mb-3">Daftar Riwayat Transaksi</h5>

        <div class="table-responsive">

            <table class="table table-bordered table-striped align-middle">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Transaksi</th>
                        <th>Tanggal</th>
                        <th>Nama Pelanggan</th>
                        <th>No. HP</th>
                        <th>Layanan</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Nota</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($data && mysqli_num_rows($data) > 0): ?>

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
                            Tidak ada transaksi pada tanggal tersebut.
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