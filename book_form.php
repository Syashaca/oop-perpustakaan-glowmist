<?php
session_start();
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit;
}

require_once 'src/Entities/Book.php';
require_once 'src/Entities/Category.php';

// Inisialisasi variabel
$title = "";
$author = "";
$stock = 0;
$categoryId = 1;
$isEdit = false;
$error = "";

// Jika ada ID di URL, berarti Mode EDIT
if (isset($_GET['id'])) {
    try {
        $book = Book::find($_GET['id']);
        $title = $book->title;
        $author = $book->author;
        $stock = $book->stock;
        $categoryId = $book->category_id;
        $isEdit = true;
    } catch (Exception $e) {
        die("Buku tidak ditemukan!");
    }
}

// HANDLE SUBMIT FORM
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $stock = $_POST['stock'];
    $categoryId = $_POST['category_id'];

    if ($title && $author) {
        if ($isEdit) {
            // Update logic
            $book->title = $title;
            $book->author = $author;
            $book->stock = $stock;
            $book->category_id = $categoryId;
            $book->update();
        } else {
            // Insert logic
            $newBook = new Book($title, $author, $categoryId, $stock);
            $newBook->save();
        }
        // Redirect kembali ke list
        header("Location: manage_books.php");
        exit;
    } else {
        $error = "Judul dan Penulis wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $isEdit ? 'Edit Buku' : 'Tambah Buku' ?> - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">

    <div class="card shadow-sm mx-auto" style="max-width: 600px; border-radius: 15px;">
        <div class="card-header bg-white py-3">
            <h4 class="mb-0 fw-bold"><?= $isEdit ? '✏️ Edit Buku' : '➕ Tambah Buku Baru' ?></h4>
        </div>
        <div class="card-body p-4">
            
            <?php if($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase text-muted">Judul Buku</label>
                    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($title) ?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase text-muted">Penulis</label>
                    <input type="text" name="author" class="form-control" value="<?= htmlspecialchars($author) ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Kategori</label>
                        <select name="category_id" class="form-select">
                            <!-- Hardcoded sementara, harusnya ambil dari DB Categories -->
                            <option value="1" <?= $categoryId == 1 ? 'selected' : '' ?>>Fiksi</option>
                            <option value="2" <?= $categoryId == 2 ? 'selected' : '' ?>>Sains</option>
                            <option value="3" <?= $categoryId == 3 ? 'selected' : '' ?>>Sejarah</option>
                            <option value="4" <?= $categoryId == 4 ? 'selected' : '' ?>>Teknologi</option>
                            <option value="5" <?= $categoryId == 5 ? 'selected' : '' ?>>Bisnis</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Stok Buku</label>
                        <input type="number" name="stock" class="form-control" value="<?= $stock ?>" min="0" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between pt-3 border-top">
                    <a href="manage_books.php" class="btn btn-light text-muted">Batal</a>
                    <button type="submit" class="btn btn-primary px-4 fw-bold">
                        <?= $isEdit ? 'SIMPAN PERUBAHAN' : 'TAMBAH BUKU' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
