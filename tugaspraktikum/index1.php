<?php 
require "./koneksi/koneksi.php";

$query = "SELECT * FROM pendaftar";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Pendaftaran</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: #fafafa;
}
.navbar{
    background:#ececec;
}
.table td, .table th{
    vertical-align: middle;
}
</style>
</head>
<body>

<nav class="navbar px-4">
    <h4 class="mt-2">Kabar Kampus</h4>

    <a href="./registrasi.php" class="btn btn-success">
        Form Registrasi
    </a>
</nav>

<div class="container mt-4">
    <h2>Dashboard Pendaftaran</h2>
    <hr>

    <table class="table table-bordered text-center">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Gender</th>
                <th width="170px">Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php if(mysqli_num_rows($result) == 0) { ?>
            <tr>
                <td colspan="5">Tidak ada data.</td>
            </tr>
        <?php } else { ?>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['jurusan'] ?></td>
                <td><?= $row['gender'] ?></td>
                <td>
                    <!-- Detail -->
                    <a href="./detail.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-eye"></i> 👁
                    </a>

                    <!-- Edit -->
                    <a href="./update_page.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                        ✏
                    </a>

                    <!-- Delete -->
                    <a onclick="return confirm('Yakin hapus data?')" 
                       href="./koneksi/delete.php?id=<?= $row['id'] ?>" 
                       class="btn btn-danger btn-sm">
                       🗑
                    </a>
                </td>
            </tr>
            <?php } ?>
        <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
