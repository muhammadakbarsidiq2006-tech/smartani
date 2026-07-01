<?php
session_start();
require_once '../../config/database.php';

// Proteksi Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Cari nama file gambar di database sebelum dihapus
    $stmt = $pdo->prepare("SELECT gambar FROM penyakit_tanaman WHERE id_penyakit = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch();
    
    // Hapus file fisik gambar dari folder uploads/penyakit/
    if ($data) {
        $path = '../../uploads/penyakit/' . $data['gambar'];
        if (file_exists($path) && !empty($data['gambar'])) {
            unlink($path); 
        }
        
        // Hapus baris data dari database
        $delete = $pdo->prepare("DELETE FROM penyakit_tanaman WHERE id_penyakit = ?");
        $delete->execute([$id]);
    }
}

// Kembalikan ke halaman daftar
header("Location: index.php");
exit();
?>