<?php
$host     = 'localhost';
$dbname   = 'company_profile';
$username = 'root';
$password = '';         

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>