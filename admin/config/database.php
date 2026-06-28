<?php
// Konfigurasi koneksi ke database
$host     = 'localhost';
$dbname   = 'company_profile';
$username = 'root';       // username default XAMPP
$password = '';           // password default XAMPP (kosong)

// Membuat koneksi
$conn = mysqli_connect($host, $username, $password, $dbname);

// Cek apakah koneksi berhasil
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset agar karakter Indonesia tampil dengan benar
mysqli_set_charset($conn, "utf8");
?>