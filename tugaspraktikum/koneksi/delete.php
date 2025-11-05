<?php
// TO DO
// 1. Require Koneksi
require "koneksi.php";

// 2. Tangkap ID
$id = $_GET['id'];

// 3. Query Delete
$query = "DELETE FROM pendaftar WHERE id = '$id'";
$result = mysqli_query($koneksi, $query);

// 4. Control Handling
if ($result) {
    header("Location: ../index1.php");
} else {
    echo "Error delete data: <br>" . mysqli_error($koneksi);
}
?>