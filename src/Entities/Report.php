<?php
require_once __DIR__ . '/../../config/Database.php';

class Report {
    // 1. Menghitung Total Uang Denda yang Masuk
    public static function getTotalFines() {
        $conn = Database::getInstance();
        $stmt = $conn->query("SELECT SUM(fine_amount) as total FROM loans WHERE status = 'returned'");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    // 2. Menghitung Total Judul Buku
    public static function countBooks() {
        $conn = Database::getInstance();
        $stmt = $conn->query("SELECT COUNT(*) as total FROM books");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    // 3. Menghitung Berapa Kali Peminjaman Terjadi (Popularitas Perpustakaan)
    public static function countTotalLoans() {
        $conn = Database::getInstance();
        $stmt = $conn->query("SELECT COUNT(*) as total FROM loans");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
}
