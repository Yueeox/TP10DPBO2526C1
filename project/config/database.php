<?php

/**
 * Konfigurasi koneksi database menggunakan PDO.
 * Mode error disetel ke EXCEPTION agar pelanggaran constraint/trigger
 * dari MySQL dapat ditangkap oleh lapisan aplikasi.
 */
$host = 'localhost';
$database = 'booking_lapangan';
$username = 'root';
$password = '';

$dsn = "mysql:host={$host};dbname={$database};charset=utf8mb4";

$pdo = new PDO($dsn, $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
