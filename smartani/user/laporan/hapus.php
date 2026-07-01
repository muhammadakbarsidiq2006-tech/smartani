<?php
session_start();
require_once('../../config/database.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../../auth/login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id_laporan = $_GET['id'];
    $id_user = $_SESSION['user_id'];
    
    // Pastikan user hanya bisa menghapus laporannya sendiri
    $stmt = $pdo->prepare("DELETE FROM laporan_tanam WHERE id_laporan = ? AND id_user = ?");
    $stmt->execute([$id_laporan, $id_user]);
}

header("Location: index.php");
exit();
?>