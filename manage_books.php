<?php
session_start();
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit;
}

require_once 'src/Entities/Book.php';
require_once 'src/Entities/Category.php';

$pesan = "";

// HANDLE DELETE
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete') {
    $book = new Book();
    if ($book->delete($_POST['id'])) {
        $pesan = "Buku berhasil dihapus!";
    }
}

$books = Book::getAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Buku - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-radius: 12px; }
        .table-hover tbody tr:hover { background-color: #f8f9fa; }
    </style>
</head>
<body class="p-4">

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark"><i class="fas fa-book me-2"></i> Manajemen Buku</h2>
            <p class="text-muted">Tambah, edit, atau hapus koleksi buku perpustakaan.</p>
        </div>
        <div>
            <a href="index.php" class="btn btn-outline-secondary me-2"><i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard</a>
            <a href="book_form.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Tambah Buku Baru</a>
        </div>
    </div>

    <?php if ($pesan): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?= $pesan ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">Judul Buku</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($books)): ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada data buku.</td></tr>
                    <?php else: foreach($books as $b): ?>
                    <tr>
                        <td class="ps-4 fw-bold text-dark"><?= $b['title'] ?></td>
                        <td class="text-muted"><?= $b['author'] ?></td>
                        <td><span class="badge bg-info text-dark bg-opacity-10 text-info border border-info border-opacity-25"><?= $b['category_name'] ?? '-' ?></span></td>
                        <td>
                            <?php if($b['stock'] > 0): ?>
                                <span class="badge bg-success">Tersedia: <?= $b['stock'] ?></span>
                            <?php else: ?>
                                <span class="badge bg-danger">Habis</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-4">
                            <a href="book_form.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-warning me-1" title="Edit"><i class="fas fa-edit"></i></a>
                            <form method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
