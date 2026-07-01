<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $stmt = $pdo->prepare("SELECT gambar FROM artikel WHERE id_artikel = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch();
    
    if ($data) {
        $path = '../../uploads/artikel/' . $data['gambar'];
        if (file_exists($path) && !empty($data['gambar'])) unlink($path); 
        
        $delete = $pdo->prepare("DELETE FROM artikel WHERE id_artikel = ?");
        $delete->execute([$id]);
    }
}
header("Location: index.php");
exit();
?>