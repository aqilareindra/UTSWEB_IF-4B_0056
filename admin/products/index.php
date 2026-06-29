<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php"); exit;
}
require_once '../config/database.php';
/** @var \mysqli $conn */

$products = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .img-thumbnail-table {
            width: 80px;
            height: 80px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">📦 Kelola Produk</span>
        <div class="d-flex gap-2">
            <a href="../dashboard.php" class="btn btn-outline-light btn-sm">← Dashboard</a>
            <a href="../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= htmlspecialchars($_GET['msg']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['err'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= htmlspecialchars($_GET['err']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Daftar Produk</h4>
        <a href="create.php" class="btn btn-primary">+ Tambah Produk</a>
    </div>

    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $ada = false;
            while ($p = mysqli_fetch_assoc($products)):
                $ada = true;
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>
                    <?php if (!empty($p['gambar']) && file_exists('../uploads/' . $p['gambar'])): ?>
                        <img src="../uploads/<?= htmlspecialchars($p['gambar']) ?>"
                             class="img-thumbnail-table rounded">
                    <?php else: ?>
                        <span class="text-muted fst-italic">Tidak ada gambar</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($p['nama']) ?></td>
                <td><?= nl2br(htmlspecialchars($p['deskripsi'])) ?></td>
                <td>
                    <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                    <a href="delete.php?id=<?= $p['id'] ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin ingin menghapus produk \'<?= htmlspecialchars($p['nama']) ?>\'?')">
                       🗑️ Hapus
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>

            <?php if (!$ada): ?>
            <tr>
                <td colspan="5" class="text-center text-muted fst-italic py-4">
                    Belum ada produk. Klik "+ Tambah Produk" untuk menambahkan.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>