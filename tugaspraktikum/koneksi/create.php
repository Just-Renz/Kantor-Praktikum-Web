<?php
// 1. Panggil koneksi ke database
require "koneksi.php";

// 2. Tangkap data dari form
$nama     = $_POST["nama"];
$email    = $_POST["email"];
$telepon  = $_POST["telepon"];
$password = $_POST["password"];
$alasan   = $_POST["alasan"];
$gender   = $_POST["gender"];

// Handle checkbox (minat)
$minat = isset($_POST["minat"]) ? implode(", ", $_POST["minat"]) : "-";

// Handle jurusan (pakai value dari <option>)
switch ($_POST["jurusan"]) {
    case "if":
        $jurusan = "Informatika";
        break;
    case "si":
        $jurusan = "Sistem Informasi";
        break;
    case "tk":
        $jurusan = "Teknik Kimia";
        break;
    default:
        $jurusan = "-";
        break;
}

// 3. Query insert (tanpa kolom id, biar auto_increment)
$query = "INSERT INTO pendaftar (nama, email, no_hp, password, jurusan, minat_topik, gender, alasan)
VALUES ('$nama', '$email', '$telepon', '$password', '$jurusan', '$minat', '$gender', '$alasan')";

// 4. Eksekusi query
if (mysqli_query($koneksi, $query)) {
    header("Location: ../index1.php");
    exit();
} else {
    echo "Error insert data: " . mysqli_error($koneksi);
}
?>
