<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php"); exit;
}
require_once '../config/database.php';
/** @var \mysqli $conn */

$id = intval($_GET['id'] ?? 0);

// Ambil data produk dulu untuk mendapatkan nama file gambar
$stmt = mysqli_prepare($conn, "SELECT gambar FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($product) {
    // Hapus file gambar dari folder uploads jika ada
    if (!empty($product['gambar']) && file_exists('../uploads/' . $product['gambar'])) {
        unlink('../uploads/' . $product['gambar']);
    }

    // Hapus data dari database
    $stmt = mysqli_prepare($conn, "DELETE FROM products WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: index.php?msg=Produk berhasil dihapus!");
} else {
    header("Location: index.php?err=Produk tidak ditemukan!");
}
exit;
?>