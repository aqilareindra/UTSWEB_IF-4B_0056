<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php"); exit;
}
require_once '../config/database.php';
/** @var \mysqli $conn */

$id   = intval($_GET['id'] ?? 0);
$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Jika produk tidak ditemukan, kembali ke daftar
if (!$product) {
    header("Location: index.php?err=Produk tidak ditemukan!"); exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $namaFile  = $product['gambar']; // default: gambar lama

    if (empty($nama)) {
        $error = "Nama produk wajib diisi!";
    } else {

        // Proses upload gambar baru jika admin memilih file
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
                $namaFileBaru = uniqid('produk_') . '.' . $ekstensi;
                $folderTuju   = '../uploads/' . $namaFileBaru;

                if (move_uploaded_file($gambar['tmp_name'], $folderTuju)) {
                    // Hapus gambar lama jika ada
                    if (!empty($product['gambar']) && file_exists('../uploads/' . $product['gambar'])) {
                        unlink('../uploads/' . $product['gambar']);
                    }
                    $namaFile = $namaFileBaru;
                } else {
                    $error = "Gagal mengupload gambar. Cek izin folder uploads/.";
                }
            }
        }

        // Hapus gambar jika admin mencentang checkbox hapus gambar
        if (isset($_POST['hapus_gambar']) && empty($_FILES['gambar']['name'])) {
            if (!empty($product['gambar']) && file_exists('../uploads/' . $product['gambar'])) {
                unlink('../uploads/' . $product['gambar']);
            }
            $namaFile = null;
        }

        // Update database jika tidak ada error
        if (empty($error)) {
            $stmt = mysqli_prepare($conn,
                "UPDATE products SET nama=?, deskripsi=?, gambar=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "sssi", $nama, $deskripsi, $namaFile, $id);
            mysqli_stmt_execute($stmt);
            header("Location: index.php?msg=Produk berhasil diperbarui!");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .img-preview-edit {
            max-width: 200px;
            max-height: 200px;
            object-fit: cover;
            border-radius: 8px;
        }
        #preview-gambar-baru {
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
        <span class="navbar-brand">✏️ Edit Produk</span>
        <div class="d-flex gap-2">
            <a href="index.php" class="btn btn-outline-light btn-sm">← Kembali</a>
            <a href="../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4" style="max-width: 600px;">
    <h4>Edit Produk</h4>
    <hr>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data">

        <div class="mb-3">
            <label class="form-label fw-bold">Nama Produk <span class="text-danger">*</span></label>
            <input type="text" name="nama" class="form-control"
                   value="<?= htmlspecialchars($product['nama']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Deskripsi Produk</label>
            <textarea name="deskripsi" class="form-control" rows="4"><?= htmlspecialchars($product['deskripsi']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Gambar Produk</label>

            <!-- Tampilkan gambar saat ini jika ada -->
            <?php if (!empty($product['gambar']) && file_exists('../uploads/' . $product['gambar'])): ?>
                <div class="mb-2">
                    <p class="text-muted mb-1">Gambar saat ini:</p>
                    <img src="../uploads/<?= htmlspecialchars($product['gambar']) ?>"
                         class="img-preview-edit">
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" 
                           name="hapus_gambar" id="hapusGambar">
                    <label class="form-check-label text-danger" for="hapusGambar">
                        Hapus gambar ini
                    </label>
                </div>
            <?php else: ?>
                <p class="text-muted fst-italic mb-2">Belum ada gambar.</p>
            <?php endif; ?>

            <input type="file" name="gambar" class="form-control"
                   accept=".jpg,.jpeg,.png,.webp"
                   onchange="previewGambarBaru(this)">
            <div class="form-text">Biarkan kosong jika tidak ingin mengubah gambar. Format: JPG, JPEG, PNG, WEBP. Maks 2 MB.</div>
            <img id="preview-gambar-baru" src="" alt="Preview Gambar Baru">
        </div>

        <div class="d-flex gap-2">
            <a href="index.php" class="btn btn-secondary">← Batal</a>
            <button type="submit" class="btn btn-warning">💾 Update Produk</button>
        </div>

    </form>
</div>

<script>
function previewGambarBaru(input) {
    const preview = document.getElementById('preview-gambar-baru');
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