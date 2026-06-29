<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/database.php';
/** @var \mysqli $conn */

$result       = mysqli_query($conn, "SELECT COUNT(*) as total FROM products");
$row          = mysqli_fetch_assoc($result);
$totalProduct = $row['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">⚙️ Admin Panel</span>
        <div class="d-flex align-items-center gap-3">
            <span class="text-white">Halo, <?= htmlspecialchars($_SESSION['admin_user']) ?>!</span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h4>Dashboard</h4>
    <hr>

    <div class="row">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Produk</h5>
                    <p class="card-text display-6"><?= $totalProduct ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="products/index.php" class="btn btn-success">📦 Kelola Produk</a>
        <a href="../index.html" class="btn btn-secondary ms-2" target="_blank">🌐 Lihat Website</a>
    </div>
</div>

</body>
</html>