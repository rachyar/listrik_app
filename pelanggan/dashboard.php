<?php
session_start();
if($_SESSION['role'] != 'pelanggan'){ header("Location: ../index.php"); exit; }
include '../config/koneksi.php';

$id_pelanggan = $_SESSION['id_pelanggan'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pelanggan Area</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h3>Info Tagihan Listrik</h3>
            <a href="../logout.php" class="btn btn-danger">Logout</a>
        </div>
        
        <p>Halo, Silakan cek tagihan Anda di bawah ini:</p>

        <table>
            <tr>
                <th>Bulan/Tahun</th>
                <th>Jumlah Meter</th>
                <th>Total Bayar (Estimasi)</th>
                <th>Status</th>
            </tr>
            <?php
            // Query menampilkan tagihan HANYA milik pelanggan yang login
            // Menghitung biaya (Jumlah Meter * Tarif per kWh)
            $sql = "SELECT t.*, tr.tarifperkwh 
                    FROM tagihan t
                    JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
                    JOIN tarif tr ON p.id_tarif = tr.id_tarif
                    WHERE t.id_pelanggan = ?";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_pelanggan]);
            
            while($row = $stmt->fetch()){
                $biaya = $row['jumlah_meter'] * $row['tarifperkwh'];
                $status_color = $row['status'] == 'Lunas' ? 'green' : 'red';
                
                echo "<tr>
                    <td>{$row['bulan']} {$row['tahun']}</td>
                    <td>{$row['jumlah_meter']} kWh</td>
                    <td>Rp " . number_format($biaya, 0, ',', '.') . "</td>
                    <td><b style='color:$status_color'>{$row['status']}</b></td>
                </tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>