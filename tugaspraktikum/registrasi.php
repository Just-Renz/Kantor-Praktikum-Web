<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Form Registrasi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
nav{
    background-color: rgb(127, 127, 144);
}
.tombol{
    color: white;
    text-decoration: none;
}
</style>
</head>
<body>

<nav class="navbar bg-body-tertiary">
<div class="container-fluid">
    <a class="navbar-brand">Kabar Terkini</a>
    <form class="d-flex">
        <button class="btn btn-danger"><a class="tombol" href="./index1.php">Kembali</a></button>
    </form>
</div>
</nav>
    
<h2 class="text-center mt-3">Formulir Pendaftaran Akun</h2>
<hr>

<div class="d-flex justify-content-center">
<form action="./koneksi/create.php" method="POST" class="w-50 bg-light p-4">

<div class="d-flex">
<div class="form-group w-50 me-2">
    <label class="form-label">Nama Lengkap</label>
    <input type="text" class="form-control" name="nama" required placeholder="Masukan Nama Anda">
</div>

<div class="form-group w-50">
    <label class="form-label">Alamat Email</label>
    <input type="email" class="form-control" name="email" required placeholder="contoh@gmail.com">
</div>
</div>

<br>

<div class="d-flex">
<div class="form-group w-50 me-2">
    <label class="form-label">Nomor Telepon</label>
    <input type="text" class="form-control" name="telepon" required>
</div>

<div class="form-group w-50">
    <label class="form-label">Password Akun</label>
    <input type="password" class="form-control" name="password" required>
</div>
</div>

<br>

<label>Jurusan</label>
<select class="form-select" name="jurusan" required>
    <option value="">Pilih Jurusan</option>
    <option value="if">Informatika</option>
    <option value="si">Sistem Informasi</option>
    <option value="tk">Teknik Kimia</option>
</select>

<br>

<label>Minat Topik</label>
<div class="form-check">
  <input class="form-check-input" type="checkbox" name="minat[]" value="Event Kampus">
  <label class="form-check-label">Event Kampus</label>
</div>

<div class="form-check">
  <input class="form-check-input" type="checkbox" name="minat[]" value="Teknologi">
  <label class="form-check-label">Teknologi</label>
</div>

<div class="form-check">
  <input class="form-check-input" type="checkbox" name="minat[]" value="Politik">
  <label class="form-check-label">Politik</label>
</div>

<div class="form-check">
  <input class="form-check-input" type="checkbox" name="minat[]" value="Musik">
  <label class="form-check-label">Musik</label>
</div>

<br>

<label>Gender</label>
<div class="form-check">
  <input class="form-check-input" type="radio" name="gender" value="Laki-Laki" required>
  <label class="form-check-label">Laki-Laki</label>
</div>

<div class="form-check">
  <input class="form-check-input" type="radio" name="gender" value="Perempuan">
  <label class="form-check-label">Perempuan</label>
</div>

<div class="form-check">
  <input class="form-check-input" type="radio" name="gender" value="Lainnya">
  <label class="form-check-label">Lainnya</label>
</div>

<br>

<label>Alasan Bergabung</label>
<textarea class="form-control" name="alasan" style="height: 100px"></textarea>

<br>

<div class="row">
    <button type="submit" name="submit" class="btn btn-primary col-10">Daftar Sekarang</button>
    <button type="reset" class="btn btn-danger col-2">Reset</button>
</div>

</form>
</div>

</body>
</html>
