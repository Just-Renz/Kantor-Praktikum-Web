<?php
require "./koneksi/koneksi.php";

// pastikan ada parameter id di URL
if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan.";
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM pendaftar WHERE id = '$id'";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) == 0) {
    echo "Data tidak ditemukan.";
    exit;
}

$data = mysqli_fetch_assoc($result);

// Format tampilan minat topik
if (empty(trim($data['minat_topik']))) {
    $minat = "-";
} else {
    // pastikan selalu diakhiri dengan titik
    $minat = rtrim($data['minat_topik'], ', ') . '.';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #fafafa;
        }
        .navbar {
            background: #ececec;
        }
        .card {
            background: #e9ecef;
            padding: 30px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<nav class="navbar px-4">
    <h4 class="mt-2">Kabar Kampus</h4>
    <a href="./registrasi.php" class="btn btn-success">Form Registrasi</a>
</nav>

<div class="container mt-4">
    <div class="card mx-auto w-75">
        <h4>Data Pendaftar</h4>
        <hr>

        <p><strong>ID:</strong> <?= $data['id'] ?></p>
        <p><strong>Nama:</strong> <?= $data['nama'] ?></p>
        <p><strong>Email:</strong> <?= $data['email'] ?></p>
        <p><strong>Nomor Telepon:</strong> <?= $data['no_hp'] ?></p>
        <p><strong>Password:</strong> <?= $data['password'] ?></p>
        <p><strong>Jurusan:</strong> <?= $data['jurusan'] ?></p>
        <p><strong>Minat Topik:</strong> <?= $minat ?></p>
        <p><strong>Gender:</strong> <?= $data['gender'] ?></p>
        <p><strong>Alasan:</strong> <?= $data['alasan'] ?></p>

        <a href="./index1.php" class="btn btn-dark mt-3">Kembali ke Dashboard</a>
    </div>
</div>

</body>
</html>
