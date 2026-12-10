<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$pesan = "";

// Mengubah status laundry
if (isset($_POST['ubah_status'])) {
    $id = (int) $_POST['id'];
    $status = $_POST['status'];

    $daftarStatus = ["Diproses", "Selesai", "Diambil"];

    if (in_array($status, $daftarStatus, true)) {
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE transaksi SET status = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "si", $status, $id);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: proses.php");
            exit;
        } else {
            $pesan = "Gagal memperbarui status laundry.";
        }
    }
}

// Mengambil data transaksi dan pelanggan
$data = mysqli_query($conn,
    "SELECT transaksi.*, pelanggan.nama, pelanggan.no_hp
     FROM transaksi
     INNER JOIN pelanggan
     ON transaksi.pelanggan_id = pelanggan.id
     ORDER BY transaksi.id DESC"
);

// Menghitung jumlah berdasarkan status
$diproses = 0;
$selesai = 0;
$diambil = 0;

if ($data) {
    while ($row = mysqli_fetch_assoc($data)) {
        if ($row['status'] == 'Diproses') {
            $diproses++;
        } elseif ($row['status'] == 'Selesai') {
            $selesai++;
        } elseif ($row['status'] == 'Diambil') {
            $diambil++;
        }
    }

    mysqli_data_seek($data, 0);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Proses Laundry - Cuci Mata Cuci Baju</title>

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
            Kembali
        </a>
    </div>
</nav>

<div class="container py-4">

    <h3 class="fw-bold">Proses Laundry</h3>
    <p>Pantau dan kelola proses cucian pelanggan.</p>

    <?php if ($pesan != ""): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($pesan); ?>
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Sedang Diproses</h6>
                <h2 class="text-warning"><?php echo $diproses; ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Laundry Selesai</h6>
                <h2 class="text-success"><?php echo $selesai; ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Sudah Diambil</h6>
                <h2 class="text-primary"><?php echo $diambil; ?></h2>
            </div>
        </div>

    </div>

    <div class="card shadow-sm p-4">

        <h5 class="fw-bold">Daftar Proses Cucian</h5>

        <div class="table-responsive">

            <table class="table table-bordered table-striped mt-3">

                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Pelanggan</th>
                        <th>Nomor HP</th>
                        <th>Berat</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($data && mysqli_num_rows($data) > 0): ?>

                        <?php $no = 1; ?>

                        <?php while ($row = mysqli_fetch_assoc($data)): ?>

                            <tr>
                                <td><?php echo $no++; ?></td>

                                <td>
                                    <?php echo htmlspecialchars($row['nama']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['no_hp']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['jumlah']); ?> kg
                                </td>

                                <td>
                                    Rp<?php echo number_format($row['total_harga'], 0, ',', '.'); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['status']); ?>
                                </td>

                                <td>
                                    <form method="POST">

                                        <input type="hidden" name="id"
                                        value="<?php echo $row['id']; ?>">

                                        <select name="status"
                                        class="form-select form-select-sm mb-2">

                                            <option value="Diproses"
                                            <?php echo $row['status'] == 'Diproses' ? 'selected' : ''; ?>>
                                                Diproses
                                            </option>

                                            <option value="Selesai"
                                            <?php echo $row['status'] == 'Selesai' ? 'selected' : ''; ?>>
                                                Selesai
                                            </option>

                                            <option value="Diambil"
                                            <?php echo $row['status'] == 'Diambil' ? 'selected' : ''; ?>>
                                                Diambil
                                            </option>

                                        </select>

                                        <button type="submit"
                                        name="ubah_status"
                                        class="btn btn-success btn-sm">
                                            Update Status
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data proses laundry.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>