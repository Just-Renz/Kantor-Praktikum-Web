<?php 
$hostname = "localhost";
$username = "root";
$password = "";
$database = "kantorweb";

$koneksi = new mysqli($hostname, $username, $password, $database);

if($koneksi->connect_error){
    die("maaf koneksi gagal: ".$koneksi->connect_error);
}
?>