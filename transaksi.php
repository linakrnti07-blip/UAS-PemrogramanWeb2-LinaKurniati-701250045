<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$pesan = "";

// DAFTAR HARGA LAYANAN
$daftarLayanan = [
    "Cuci Kering" => [
        "harga" => 3000,
        "satuan" => "kg"
    ],
    "Cuci Setrika" => [
        "harga" => 5000,
        "satuan" => "kg"
    ],
    "Setrika Saja" => [
        "harga" => 3000,
        "satuan" => "kg"
    ],
    "Cuci Selimut" => [
        "harga" => 10000,
        "satuan" => "pcs"
    ],
    "Cuci Bed Cover" => [
        "harga" => 15000,
        "satuan" => "pcs"
    ]
];

// TAMBAH TRANSAKSI
if (isset($_POST['tambah'])) {

    $pelanggan_id = (int) $_POST['pelanggan_id'];
    $jenis_layanan = $_POST['jenis_layanan'] ?? "";
    $jumlah = (float) ($_POST['jumlah'] ?? 0);
    $status = "Diproses";

    if (
        $pelanggan_id <= 0 ||
        !isset($daftarLayanan[$jenis_layanan]) ||
        $jumlah <= 0
    ) {
        $pesan = "Periksa kembali pelanggan, layanan, dan jumlah.";
    } else {

        $harga = $daftarLayanan[$jenis_layanan]['harga'];
        $satuan = $daftarLayanan[$jenis_layanan]['satuan'];

        // Layanan satuan pcs harus menggunakan bilangan bulat
        if ($satuan == "pcs" && $jumlah != (int) $jumlah) {
            $pesan = "Jumlah selimut atau bed cover harus berupa angka bulat.";
        } else {

            $total_harga = $jumlah * $harga;

            $stmt = mysqli_prepare($conn,
                "INSERT INTO transaksi
                (pelanggan_id, jenis_layanan, jumlah, satuan, harga, total_harga, status)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "isdsdds",
                $pelanggan_id,
                $jenis_layanan,
                $jumlah,
                $satuan,
                $harga,
                $total_harga,
                $status
            );

            if (mysqli_stmt_execute($stmt)) {
                header("Location: transaksi.php");
                exit;
            } else {
                $pesan = "Gagal menyimpan transaksi: " . mysqli_error($conn);
            }
        }
    }
}

// UBAH STATUS
if (isset($_POST['ubah_status'])) {

    $id = (int) $_POST['id'];
    $status = $_POST['status'];

    $daftarStatus = ["Diproses", "Selesai", "Diambil"];

    if (in_array($status, $daftarStatus, true)) {

        $stmt = mysqli_prepare($conn,
            "UPDATE transaksi SET status = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "si", $status, $id);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: transaksi.php");
            exit;
        } else {
            $pesan = "Gagal mengubah status.";
        }
    }
}

// HAPUS TRANSAKSI
if (isset($_GET['hapus'])) {

    $id = (int) $_GET['hapus'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM transaksi WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: transaksi.php");
        exit;
    } else {
        $pesan = "Gagal menghapus transaksi.";
    }
}

// DATA PELANGGAN
$pelanggan = mysqli_query($conn,
    "SELECT * FROM pelanggan ORDER BY nama ASC"
);

// DATA TRANSAKSI
$data = mysqli_query($conn,
    "SELECT transaksi.*, pelanggan.nama, pelanggan.no_hp
     FROM transaksi
     INNER JOIN pelanggan
     ON transaksi.pelanggan_id = pelanggan.id
     ORDER BY transaksi.id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Transaksi Laundry - Cuci Mata Cuci Baju</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand fw-bold">CUCI MATA CUCI BAJU</span>
        <a href="dashboard.php" class="btn btn-light btn-sm">Kembali</a>
    </div>
</nav>

<div class="container py-4">

    <h3 class="fw-bold">Transaksi Laundry</h3>
    <p>Kelola pesanan laundry pelanggan.</p>

    <?php if ($pesan != ""): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($pesan); ?>
        </div>
    <?php endif; ?>

    <!-- DAFTAR HARGA -->
    <div class="card shadow-sm p-4 mb-4">
        <h5 class="fw-bold">Daftar Harga Layanan</h5>

        <div class="table-responsive">
            <table class="table table-bordered mt-3">
                <thead class="table-primary">
                    <tr>
                        <th>Jenis Layanan</th>
                        <th>Satuan</th>
                        <th>Harga</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($daftarLayanan as $nama => $layanan): ?>
                        <tr>
                            <td><?= htmlspecialchars($nama); ?></td>
                            <td><?= htmlspecialchars($layanan['satuan']); ?></td>
                            <td>
                                Rp<?= number_format($layanan['harga'], 0, ',', '.'); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAMBAH TRANSAKSI -->
    <div class="card shadow-sm p-4 mb-4">
        <h5 class="fw-bold">Tambah Transaksi</h5>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Nama Pelanggan</label>

                <select name="pelanggan_id" class="form-select" required>
                    <option value="">-- Pilih Pelanggan --</option>

                    <?php while ($p = mysqli_fetch_assoc($pelanggan)): ?>
                        <option value="<?= $p['id']; ?>">
                            <?= htmlspecialchars($p['nama']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Layanan</label>

                <select name="jenis_layanan" id="jenis_layanan"
                        class="form-select" required>

                    <option value="">-- Pilih Layanan --</option>

                    <?php foreach ($daftarLayanan as $nama => $layanan): ?>
                        <option
                            value="<?= htmlspecialchars($nama); ?>"
                            data-harga="<?= $layanan['harga']; ?>"
                            data-satuan="<?= $layanan['satuan']; ?>">
                            <?= htmlspecialchars($nama); ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label" id="labelJumlah">
                    Jumlah
                </label>

                <input type="number" name="jumlah" id="jumlah"
                       class="form-control" min="0.1"
                       step="0.1" placeholder="Pilih layanan dahulu"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga Layanan</label>

                <input type="text" id="harga"
                       class="form-control" value="Pilih layanan"
                       readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Estimasi Total Harga</label>

                <input type="text" id="total"
                       class="form-control fw-bold"
                       value="Rp0" readonly>
            </div>

            <button type="submit" name="tambah" class="btn btn-primary">
                Simpan Transaksi
            </button>

        </form>
    </div>

    <!-- DAFTAR TRANSAKSI -->
    <div class="card shadow-sm p-4">
        <h5 class="fw-bold">Daftar Transaksi</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-striped mt-3">

                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (mysqli_num_rows($data) > 0): ?>

                    <?php $no = 1; ?>

                    <?php while ($row = mysqli_fetch_assoc($data)): ?>

                        <tr>
                            <td><?= $no++; ?></td>

                            <td><?= htmlspecialchars($row['nama']); ?></td>

                            <td><?= htmlspecialchars($row['jenis_layanan']); ?></td>

                            <td>
                                <?= htmlspecialchars($row['jumlah']); ?>
                                <?= htmlspecialchars($row['satuan']); ?>
                            </td>

                            <td>
                                Rp<?= number_format($row['harga'], 0, ',', '.'); ?>
                            </td>

                            <td>
                                Rp<?= number_format($row['total_harga'], 0, ',', '.'); ?>
                            </td>

                            <td>
                                <form method="POST">

                                    <input type="hidden" name="id"
                                           value="<?= $row['id']; ?>">

                                    <select name="status"
                                            class="form-select form-select-sm mb-1">

                                        <?php foreach (["Diproses", "Selesai", "Diambil"] as $s): ?>

                                            <option value="<?= $s; ?>"
                                                <?= $row['status'] == $s ? 'selected' : ''; ?>>
                                                <?= $s; ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                    <button type="submit" name="ubah_status"
                                            class="btn btn-success btn-sm">
                                        Update
                                    </button>

                                </form>
                            </td>

                            <td>
                                <div class="d-flex flex-wrap gap-1">

                                    <a href="nota.php?id=<?= (int)$row['id']; ?>"
                                       class="btn btn-primary btn-sm"
                                       target="_blank">
                                        Cetak Nota
                                    </a>

                                    <a href="transaksi.php?hapus=<?= (int)$row['id']; ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                                        Hapus
                                    </a>

                                </div>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" class="text-center">
                            Belum ada transaksi laundry.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
const pilihanLayanan = document.getElementById("jenis_layanan");
const inputJumlah = document.getElementById("jumlah");
const inputHarga = document.getElementById("harga");
const inputTotal = document.getElementById("total");
const labelJumlah = document.getElementById("labelJumlah");

function formatRupiah(angka) {
    return "Rp" + Number(angka).toLocaleString("id-ID");
}

function hitungTotal() {
    const pilihan = pilihanLayanan.options[pilihanLayanan.selectedIndex];

    const harga = Number(pilihan.dataset.harga || 0);
    const satuan = pilihan.dataset.satuan || "";
    const jumlah = Number(inputJumlah.value || 0);

    if (harga <= 0) {
        inputTotal.value = "Rp0";
        return;
    }

    inputTotal.value = formatRupiah(harga * jumlah);
}

pilihanLayanan.addEventListener("change", function () {
    const pilihan = this.options[this.selectedIndex];

    const harga = Number(pilihan.dataset.harga || 0);
    const satuan = pilihan.dataset.satuan || "";

    if (harga > 0) {
        inputHarga.value = formatRupiah(harga) + " / " + satuan;

        labelJumlah.textContent =
            satuan === "kg" ? "Berat Laundry (kg)" : "Jumlah (pcs)";

        inputJumlah.min = satuan === "kg" ? "0.1" : "1";
        inputJumlah.step = satuan === "kg" ? "0.1" : "1";
        inputJumlah.placeholder =
            satuan === "kg" ? "Contoh: 2.5" : "Contoh: 1";
    } else {
        inputHarga.value = "Pilih layanan";
        labelJumlah.textContent = "Jumlah";
        inputJumlah.min = "0.1";
        inputJumlah.step = "0.1";
        inputJumlah.placeholder = "Pilih layanan dahulu";
    }

    hitungTotal();
});

inputJumlah.addEventListener("input", hitungTotal);
</script>

</body>
</html>