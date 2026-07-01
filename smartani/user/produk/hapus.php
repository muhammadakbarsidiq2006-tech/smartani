<?php
session_start();
require_once('../../config/database.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../../auth/login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $id_user = $_SESSION['user_id'];
    
    // Cari foto
    $stmt = $pdo->prepare("SELECT gambar FROM produk_marketplace WHERE id_produk = ? AND id_user = ?");
    $stmt->execute([$id, $id_user]);
    $data = $stmt->fetch();
    
    if ($data) {
        $path = '../../uploads/produk/' . $data['gambar'];
        if (file_exists($path)) unlink($path);
        
        $delete = $pdo->prepare("DELETE FROM produk_marketplace WHERE id_produk = ? AND id_user = ?");
        $delete->execute([$id, $id_user]);
    }
}
header("Location: index.php");
exit();
?>