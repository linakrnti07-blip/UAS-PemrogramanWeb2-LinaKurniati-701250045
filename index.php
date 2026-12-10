<?php
$namaLaundry = "CUCI MATA CUCI BAJU";
$namaPemilik = "Lina Kurniati";
$nim = "701250045";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $namaLaundry; ?></title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand fw-bold">
            <?php echo $namaLaundry; ?>
        </span>
    </div>
</nav>

<div class="container mt-5">

    <div class="card shadow p-4">
        <h2 class="text-primary fw-bold">
            Selamat Datang!
        </h2>

        <p>
            Sistem Manajemen Laundry
            <strong><?php echo $namaLaundry; ?></strong>
        </p>

        <hr>

        <h5>Identitas Pemilik</h5>
        <p>Nama: <?php echo $namaPemilik; ?></p>
        <p>NIM: <?php echo $nim; ?></p>

        <a href="#" class="btn btn-primary">
            Mulai Kelola Laundry
        </a>
    </div>

</div>

</body>
</html>