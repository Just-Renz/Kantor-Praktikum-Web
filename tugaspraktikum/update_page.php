<?php
// 1. Koneksi ke database
require "koneksi/koneksi.php";

// 2. Tangkap ID dan cek apakah ada di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("<h3 style='color:red; text-align:center; margin-top:50px;'>❌ Error: Parameter ID tidak ditemukan.<br>Contoh URL yang benar: update_page.php?id=1</h3>");
}

$id = (int) $_GET['id'];

// 3. Query Get Data By ID
$query = "SELECT * FROM pendaftar WHERE id = $id";
$result = mysqli_query($koneksi, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    die("<h3 style='color:red; text-align:center; margin-top:50px;'>❌ Data dengan ID $id tidak ditemukan di database.</h3>");
}

$data = mysqli_fetch_assoc($result);

// explode minat
$minat = explode(", ", $data['minat_topik']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Data</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar bg-body-tertiary">
<div class="container-fluid">
    <a class="navbar-brand">Update Data Pendaftar</a>
</div>
</nav>

<h2 class="text-center mt-3">Update Data</h2>
<hr>

<div class="d-flex justify-content-center">
<form action="./koneksi/update.php" method="POST" class="w-50 bg-light p-4">

<!-- hidden ID -->
<input type="hidden" name="id" value="<?= $data['id'] ?>">

<div class="d-flex">
<div class="form-group w-50 me-2">
    <label>Nama Lengkap</label>
    <input type="text" name="nama" value="<?= $data['nama'] ?>" class="form-control">
</div>

<div class="form-group w-50">
    <label>Email</label>
    <input type="email" name="email" value="<?= $data['email'] ?>" class="form-control">
</div>
</div>

<br>

<div class="d-flex">
<div class="form-group w-50 me-2">
    <label>Nomor Telepon</label>
    <input type="text" name="telepon" value="<?= $data['no_hp'] ?>" class="form-control">
</div>

<div class="form-group w-50">
    <label>Password</label>
    <input type="text" name="password" value="<?= $data['password'] ?>" class="form-control">
</div>
</div>

<br>

<label>Jurusan</label>
<select name="jurusan" class="form-select">
    <option value="Informatika" <?= $data['jurusan']=="Informatika" ? "selected":"" ?>>Informatika</option>
    <option value="Sistem Informasi" <?= $data['jurusan']=="Sistem Informasi" ? "selected":"" ?>>Sistem Informasi</option>
    <option value="Teknik Kimia" <?= $data['jurusan']=="Teknik Kimia" ? "selected":"" ?>>Teknik Kimia</option>
</select>

<br>

<label>Minat Topik</label><br>

<div class="form-check">
  <input class="form-check-input" type="checkbox" name="minat[]" value="Event Kampus" 
    <?= in_array("Event Kampus", $minat) ? "checked" : "" ?>>
  <label class="form-check-label">Event Kampus</label>
</div>

<div class="form-check">
  <input class="form-check-input" type="checkbox" name="minat[]" value="Teknologi" 
    <?= in_array("Teknologi", $minat) ? "checked" : "" ?>>
  <label class="form-check-label">Teknologi</label>
</div>

<div class="form-check">
  <input class="form-check-input" type="checkbox" name="minat[]" value="Politik" 
    <?= in_array("Politik", $minat) ? "checked" : "" ?>>
  <label class="form-check-label">Politik</label>
</div>

<div class="form-check">
  <input class="form-check-input" type="checkbox" name="minat[]" value="Musik" 
    <?= in_array("Musik", $minat) ? "checked" : "" ?>>
  <label class="form-check-label">Musik</label>
</div>

<br>

<label>Gender</label><br>
<div class="form-check">
  <input class="form-check-input" type="radio" name="gender" value="Laki-Laki" <?= $data['gender']=="Laki-Laki"?"checked":"" ?>>
  <label>Laki-Laki</label>
</div>

<div class="form-check">
  <input class="form-check-input" type="radio" name="gender" value="Perempuan" <?= $data['gender']=="Perempuan"?"checked":"" ?>>
  <label>Perempuan</label>
</div>

<div class="form-check">
  <input class="form-check-input" type="radio" name="gender" value="Lainnya" <?= $data['gender']=="Lainnya"?"checked":"" ?>>
  <label>Lainnya</label>
</div>

<br>

<label>Alasan Bergabung</label>
<textarea class="form-control" name="alasan" style="height:100px;"><?= $data['alasan'] ?></textarea>

<br>

<div class="row">
    <button type="submit" name="submit" class="btn btn-primary col-10">Update Data</button>
    <button type="reset" class="btn btn-danger col-2">Reset</button>
</div>
</form>
</div>

</body>
</html>
