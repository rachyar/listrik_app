<?php
session_start();
include 'config/koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

// 1. Cek di tabel USER (Admin/Petugas)
$stmt = $pdo->prepare("SELECT * FROM user WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user) {
    // Validasi Password (gunakan password_verify jika password di-hash)
    // Untuk simulasi tugas ini, kita pakai plain text sesuai data tugas 3, tapi idealnya di-hash.
    if ($password == $user['password']) {
        $_SESSION['username'] = $username;
        $_SESSION['role'] = 'admin';
        $_SESSION['id_user'] = $user['id_user'];
        header("Location: admin/dashboard.php");
        exit;
    }
}

// 2. Jika tidak ketemu, Cek di tabel PELANGGAN
$stmt2 = $pdo->prepare("SELECT * FROM pelanggan WHERE username = ?");
$stmt2->execute([$username]);
$pelanggan = $stmt2->fetch();

if ($pelanggan) {
    if ($password == $pelanggan['password']) {
        $_SESSION['username'] = $username;
        $_SESSION['role'] = 'pelanggan';
        $_SESSION['id_pelanggan'] = $pelanggan['id_pelanggan'];
        header("Location: pelanggan/dashboard.php");
        exit;
    }
}

// Jika gagal
header("Location: index.php?pesan=Username atau Password Salah!");
?>