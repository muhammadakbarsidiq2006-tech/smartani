<?php
// Konfigurasi Database
$host     = 'localhost';
$dbname   = 'smartani';
$username = 'root'; // Sesuaikan dengan username database Anda
$password = '';     // Sesuaikan dengan password database Anda

try {
    // Membuat instance PDO
    $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Mode error exception
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch data sebagai associative array
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Mencegah emulasi prepared statements untuk keamanan (SQL Injection protection)
    ];

    $pdo = new PDO($dsn, $username, $password, $options);
    
} catch (PDOException $e) {
    // Menangkap error jika koneksi gagal
    die("Koneksi Database Gagal: " . $e->getMessage());
}
?>