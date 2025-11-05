<?php
require "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $id       = $_POST['id'];
    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $telepon  = $_POST['telepon'];
    $password = $_POST['password'];
    $alasan   = $_POST['alasan'];
    $gender   = $_POST['gender'];

    // Checkbox "minat"
    $minat = isset($_POST['minat']) ? implode(", ", $_POST['minat']) : "-";

    // Dropdown "jurusan"
    $jurusan = $_POST['jurusan'] ?? "Teknik Kimia";

    // Query update
    $query = "UPDATE pendaftar SET 
                nama = '$nama',
                email = '$email',
                no_hp = '$telepon',
                password = '$password',
                jurusan = '$jurusan',
                minat_topik = '$minat',
                gender = '$gender',
                alasan = '$alasan'
              WHERE id = '$id'";

    $result = mysqli_query($koneksi, $query);

    if ($result) {
        header("Location: ../index1.php");
        exit;
    } else {
        echo "Error update data: " . mysqli_error($koneksi);
    }
}
?>
