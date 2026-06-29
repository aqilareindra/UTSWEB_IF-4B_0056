<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php"); exit;
}
require_once '../config/database.php';
/** @var \mysqli $conn */

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $namaFile  = null;

    // Validasi nama produk
    if (empty($nama)) {
        $error = "Nama produk wajib diisi!";
    } else {

        // Proses upload gambar jika ada file yang dipilih
        if (!empty($_FILES['gambar']['name'])) {
            $gambar        = $_FILES['gambar'];
            $ekstensiValid = ['jpg', 'jpeg', 'png', 'webp'];
            $ekstensi      = strtolower(pathinfo($gambar['name'], PATHINFO_EXTENSION));
            $ukuranMaks    = 2 * 1024 * 1024; // 2 MB

            if (!in_array($ekstensi, $ekstensiValid)) {
                $error = "Format gambar tidak valid! Gunakan JPG, JPEG, PNG, atau WEBP.";
            } elseif ($gambar['size'] > $ukuranMaks) {
                $error = "Ukuran gambar terlalu besar! Maksimal 2 MB.";
            } else {
                // Buat nama file unik agar tidak bentrok
                $namaFile   = uniqid('produk_') . '.' . $ekstensi;
                $folderTuju = '../uploads/' . $namaFile;

                if (!move_uploaded_file($gambar['tmp_name'], $folderTuju)) {
                    $error = "Gagal mengupload gambar. Cek izin folder uploads/.";
                }
            }
        }

        // Simpan ke database jika tidak ada error
        if (empty($error)) {
            $stmt = mysqli_prepare($conn,
                "INSERT INTO products (nama, deskripsi, gambar) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sss", $nama, $deskripsi, $namaFile);
            mysqli_stmt_execute($stmt);
            header("Location: index.php?msg=Produk berhasil ditambahkan!");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        #preview-gambar {
            max-width: 200px;
            max-height: 200px;
            object-fit: cover;
            border-radius: 8px;
            display: none;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">📦 Tambah Produk</span>
        <div class="d-flex gap-2">
            <a href="index.php" class="btn btn-outline-light btn-sm">← Kembali</a>
            <a href="../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4" style="max-width: 600px;">
    <h4>Tambah Produk Baru</h4>
    <hr>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data">

        <div class="mb-3">
            <label class="form-label fw-bold">Nama Produk <span class="text-danger">*</span></label>
            <input type="text" name="nama" class="form-control"
                   placeholder="Masukkan nama produk"
                   value="<?= isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : '' ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Deskripsi Produk</label>
            <textarea name="deskripsi" class="form-control" rows="4"
                      placeholder="Masukkan deskripsi produk (opsional)"><?= isset($_POST['deskripsi']) ? htmlspecialchars($_POST['deskripsi']) : '' ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Gambar Produk</label>
            <input type="file" name="gambar" class="form-control" 
                   accept=".jpg,.jpeg,.png,.webp"
                   onchange="previewGambar(this)">
            <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</div>
            <!-- Preview gambar sebelum upload -->
            <img id="preview-gambar" src="" alt="Preview Gambar">
        </div>

        <div class="d-flex gap-2">
            <a href="index.php" class="btn btn-secondary">← Batal</a>
            <button type="submit" class="btn btn-primary">💾 Simpan Produk</button>
        </div>

    </form>
</div>

<script>
// Tampilkan preview gambar sebelum diupload
function previewGambar(input) {
    const preview = document.getElementById('preview-gambar');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
    }
}
</script>

</body>
</html>