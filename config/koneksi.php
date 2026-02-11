<?php

// Aktifkan pelaporan error penuh
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
/**
 * Modul Koneksi Database
 * * File ini berfungsi untuk menjembatani komunikasi antara aplikasi PHP
 * dengan database MySQL menggunakan driver PDO.
 * * @package    Config
 * @author     Rifqi (Peserta Ujian)
 * @version    1.0.0
 * @copyright  2026 - LSP Komputer
 * @link       http://localhost/listrik_app
 */

/** @var string $host Alamat server database */
$host = 'localhost';

/** @var string $db Nama database yang digunakan */
$db   = 'db_listrik_pascabayar';

/** @var string $user Username database */
$user = 'root';

/** @var string $pass Password database */
$pass = ''; 

/** @var string $charset Set karakter encoding database */
$charset = 'utf8mb4';

/** * Data Source Name (DSN)
 * String koneksi lengkap untuk PDO
 */
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Mode Error
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Hasil query jadi Array Asosiatif
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Mencegah emulasi, pakai native prepare
];

try {
    /**
     * Inisialisasi Objek PDO
     * Mencoba membuat koneksi ke database.
     * * @var PDO $pdo Objek koneksi database utama
     * @throws PDOException Jika koneksi gagal (salah password/db tidak ditemukan)
     */
    $pdo = new PDO($dsn, $user, $pass, $options);

} catch (\PDOException $e) {
    // Menangkap error dan menghentikan eksekusi script demi keamanan path
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>