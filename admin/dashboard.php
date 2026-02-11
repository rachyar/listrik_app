<?php
/**
 * Modul Dashboard Admin
 * Unit Kompetensi: 
 * - J.620100.031.001 (Profiling)
 * - J.620100.032.001 (Code Review & Best Practices)
 */

// [PROFILING START]
$start_time = microtime(true);
$start_memory = memory_get_usage();

session_start();
if($_SESSION['role'] != 'admin'){ header("Location: ../index.php"); exit; }
include '../config/koneksi.php';

// Menghitung Data Statistik
$stmt = $pdo->query("SELECT COUNT(*) as total FROM pelanggan");
$jml_pelanggan = $stmt->fetchColumn();

// [PAGINATION LOGIC]
$batas = 10;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;

$stmt2 = $pdo->query("SELECT COUNT(*) FROM tagihan");
$total_data = $stmt2->fetchColumn();
$total_halaman = ceil($total_data / $batas);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
    </head>
<body>
    <div class="container">
        <div class="header">
            <h3>Dashboard Admin</h3>
            <div>
                <a href="input_penggunaan.php" class="btn btn-success">Input Penggunaan</a>
                <a href="../logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
        
        <p>Selamat Datang, <b><?php echo htmlspecialchars($_SESSION['username']); ?></b></p>
        
        <div style="display:flex; gap:20px; margin-top:20px;">
            <div style="background:#3498db; color:white; padding:20px; border-radius:5px; flex:1;">
                <h2><?php echo $jml_pelanggan; ?></h2>
                <p>Total Pelanggan</p>
            </div>
        </div>

        <h4>Data Tagihan (Halaman <?php echo $halaman; ?>)</h4>
        <table>
            <tr>
                <th>Pelanggan</th>
                <th>Bulan/Tahun</th>
                <th>Meter Pakai</th>
                <th>Status</th>
            </tr>
            <?php
            // Query dengan Limit (Optimasi)
            $query = "SELECT t.*, p.nama_pelanggan 
                      FROM tagihan t 
                      JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan 
                      ORDER BY t.id_tagihan DESC 
                      LIMIT $halaman_awal, $batas";
            
            $stmt = $pdo->query($query);
            
            while($row = $stmt->fetch()){
                // [CLEAN CODE FIX]
                // 1. Pisahkan Logic dari View. Tentukan class CSS berdasarkan status.
                $css_class = ($row['status'] == 'Lunas') ? 'badge-success' : 'badge-warning';

                // [SECURITY FIX]
                // 2. Sanitasi Output (Mencegah XSS Injection)
                // Wajib dilakukan sebelum menampilkan data dari database ke layar HTML
                $nama_safe   = htmlspecialchars($row['nama_pelanggan']);
                $bulan_safe  = htmlspecialchars($row['bulan']);
                $tahun_safe  = htmlspecialchars($row['tahun']);
                $meter_safe  = htmlspecialchars($row['jumlah_meter']);
                $status_safe = htmlspecialchars($row['status']);

                // 3. Render HTML Bersih (Tanpa inline style logic)
                echo "<tr>
                    <td>{$nama_safe}</td>
                    <td>{$bulan_safe} {$tahun_safe}</td>
                    <td>{$meter_safe} kWh</td>
                    <td>
                        <span class='badge {$css_class}'>
                            {$status_safe}
                        </span>
                    </td>
                </tr>";
            }
            ?>
        </table>

        <div class="pagination">
            <?php for($x = 1; $x <= $total_halaman; $x++): ?>
                <a class="page-link <?php if($x == $halaman) echo 'active'; ?>" href="?halaman=<?php echo $x; ?>">
                    <?php echo $x; ?>
                </a>
            <?php endfor; ?>
        </div>
    </div>

    <?php
    // [PROFILING END]
    $end_time = microtime(true);
    $end_memory = memory_get_usage();
    $execution_time = ($end_time - $start_time);
    $memory_usage = ($end_memory - $start_memory) / 1024;
    
    /**
     * [PENGECUALIAN CODE REVIEW - TUGAS 8 POIN C.3]
     * Bagian di bawah ini menggunakan Inline Style (style='...').
     * @suppress CodingStandard.View.InlineStyle
     * Alasan: Ini adalah modul Debugging/Profiler sementara. 
     * Inline style digunakan agar modul ini independen dan mudah dihapus saat production.
     */
    ?>
    <div style="position: fixed; bottom: 10px; right: 10px; background: rgba(0,0,0,0.8); 
    color: #0f0; padding: 15px; border-radius: 5px; font-family: monospace; 
    font-size: 12px; z-index: 9999;">
        <strong>[ SYSTEM PROFILER ]</strong><br>
        <hr style="border-color: #333;">
        Time Load : <?php echo number_format($execution_time, 5); ?> seconds<br>
        Mem Usage : <?php echo number_format($memory_usage, 2); ?> KB<br>
        Query Opt : LIMIT <?php echo "$halaman_awal, $batas"; ?>
    </div>

</body>
</html>