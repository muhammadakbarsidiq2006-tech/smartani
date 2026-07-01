<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Cegah Admin menghapus dirinya sendiri melalui URL
    if ($id == $_SESSION['user_id']) {
        echo "<script>alert('Akses Ditolak: Anda tidak bisa menghapus akun Anda sendiri!'); window.location.href='index.php';</script>";
        exit();
    }
    
    // Hapus user dari database (On Delete Cascade akan mengurus sisanya)
    $delete = $pdo->prepare("DELETE FROM users WHERE id_user = ?");
    $delete->execute([$id]);
}

header("Location: index.php");
exit();
?>