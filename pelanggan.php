<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$pesan = "";

// Tambah pelanggan
if (isset($_POST['tambah'])) {
    $nama = trim($_POST['nama']);
    $no_hp = trim($_POST['no_hp']);
    $alamat = trim($_POST['alamat']);

    $stmt = mysqli_prepare($conn,
        "INSERT INTO pelanggan (nama, no_hp, alamat) VALUES (?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "sss", $nama, $no_hp, $alamat);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: pelanggan.php");
        exit;
    } else {
        $pesan = "Gagal menambahkan pelanggan.";
    }
}

// Edit pelanggan
if (isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $nama = trim($_POST['nama']);
    $no_hp = trim($_POST['no_hp']);
    $alamat = trim($_POST['alamat']);

    $stmt = mysqli_prepare($conn,
        "UPDATE pelanggan SET nama=?, no_hp=?, alamat=? WHERE id=?"
    );
    mysqli_stmt_bind_param($stmt, "sssi", $nama, $no_hp, $alamat, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: pelanggan.php");
        exit;
    } else {
        $pesan = "Gagal mengubah data pelanggan.";
    }
}

// Hapus pelanggan
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM pelanggan WHERE id=?"
    );
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: pelanggan.php");
        exit;
    } else {
        $pesan = "Pelanggan tidak dapat dihapus karena masih memiliki transaksi.";
    }
}

// Ambil data pelanggan untuk diedit
$edit = null;

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM pelanggan WHERE id=?"
    );
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $hasilEdit = mysqli_stmt_get_result($stmt);
    $edit = mysqli_fetch_assoc($hasilEdit);
}

// Ambil seluruh data pelanggan
$data = mysqli_query($conn,
    "SELECT * FROM pelanggan ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan - Cuci Mata Cuci Baju</title>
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

    <h3 class="fw-bold">Data Pelanggan</h3>
    <p>Kelola data pelanggan laundry.</p>

    <?php if ($pesan != ""): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($pesan); ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm p-4 mb-4">

        <h5 class="fw-bold">
            <?php echo $edit ? "Edit Pelanggan" : "Tambah Pelanggan"; ?>
        </h5>

        <form method="POST">

            <input type="hidden" name="id"
                value="<?php echo htmlspecialchars($edit['id'] ?? ''); ?>">

            <div class="mb-3">
                <label class="form-label">Nama Pelanggan</label>
                <input type="text" name="nama" class="form-control"
                    value="<?php echo htmlspecialchars($edit['nama'] ?? ''); ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor HP</label>
                <input type="text" name="no_hp" class="form-control"
                    value="<?php echo htmlspecialchars($edit['no_hp'] ?? ''); ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" required><?php
                    echo htmlspecialchars($edit['alamat'] ?? '');
                ?></textarea>
            </div>

            <?php if ($edit): ?>
                <button type="submit" name="update" class="btn btn-warning">
                    Simpan Perubahan
                </button>
                <a href="pelanggan.php" class="btn btn-secondary">Batal</a>
            <?php else: ?>
                <button type="submit" name="tambah" class="btn btn-primary">
                    Simpan Pelanggan
                </button>
            <?php endif; ?>

        </form>
    </div>

    <div class="card shadow-sm p-4">

        <h5 class="fw-bold">Daftar Pelanggan</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-striped mt-3">

                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Nomor HP</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (mysqli_num_rows($data) > 0): ?>
                        <?php $no = 1; ?>
                        <?php while ($row = mysqli_fetch_assoc($data)): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                <td><?php echo htmlspecialchars($row['no_hp']); ?></td>
                                <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                                <td>
                                    <a href="pelanggan.php?edit=<?php echo $row['id']; ?>"
                                        class="btn btn-warning btn-sm">Edit</a>

                                    <a href="pelanggan.php?hapus=<?php echo $row['id']; ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus pelanggan ini?')">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada data pelanggan.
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