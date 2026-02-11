<?php
/**
 * Modul Input Penggunaan Listrik (Admin)
 * * Halaman ini menangani input data meteran listrik pelanggan.
 * Menggunakan Prepared Statement untuk keamanan database.
 * * @package    AdminModule
 * @subpackage Billing
 * @author     Rifqi (Peserta Ujian)
 */

session_start();
include '../config/koneksi.php';

// Memproses Form saat tombol 'simpan' ditekan
if(isset($_POST['simpan'])){
    try {
        /** * Mengambil data input dari form HTML
         * @var int $id_pelanggan ID Pelanggan yang dipilih
         * @var string $bulan Bulan tagihan
         * @var string $tahun Tahun tagihan
         * @var int $meter_awal Posisi meteran bulan lalu
         * @var int $meter_akhir Posisi meteran saat ini
         */
        $id_pelanggan = $_POST['id_pelanggan'];
        $bulan        = $_POST['bulan'];
        $tahun        = $_POST['tahun'];
        $meter_awal   = $_POST['meter_awal'];
        $meter_akhir  = $_POST['meter_akhir'];

        /**
         * Validasi Logika Bisnis
         * @throws Exception Jika meter akhir lebih kecil dari meter awal
         */
        if($meter_akhir < $meter_awal){
            throw new Exception("Meter akhir tidak boleh lebih kecil dari meter awal!");
        }

        /**
         * Query INSERT menggunakan Prepared Statement
         * Trigger Database dari Tugas 3 akan otomatis membuat data di tabel TAGIHAN
         */
        $sql = "INSERT INTO penggunaan (id_pelanggan, bulan, tahun, meter_awal, meter_akhir) 
                VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        
        // Eksekusi query dengan binding parameter
        $stmt->execute([$id_pelanggan, $bulan, $tahun, $meter_awal, $meter_akhir]);

        echo "<script>alert('Data Berhasil Disimpan & Tagihan Terbit!'); window.location='dashboard.php';</script>";

    } catch (Exception $e) {
        // Menangkap error logika atau error database
        echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Input Penggunaan</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h3>Input Penggunaan Listrik</h3>
            <a href="dashboard.php" class="btn btn-danger">Kembali</a>
        </div>
        
        <form method="POST" style="margin-top:20px;">
            <div class="form-group">
                <label>Pilih Pelanggan</label>
                <select name="id_pelanggan" required>
                    <option value="">-- Pilih --</option>
                    <?php
                    /** @var PDOStatement $pelanggan Query untuk mengambil list pelanggan */
                    $pelanggan = $pdo->query("SELECT * FROM pelanggan");
                    while($p = $pelanggan->fetch()){
                        echo "<option value='{$p['id_pelanggan']}'>{$p['nama_pelanggan']} - {$p['nomor_kwh']}</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div style="display:flex; gap:10px;">
                <div class="form-group" style="flex:1">
                    <label>Bulan</label>
                    <select name="bulan" required>
                        <option>Januari</option><option>Februari</option><option>Maret</option>
                        </select>
                </div>
                <div class="form-group" style="flex:1">
                    <label>Tahun</label>
                    <input type="number" name="tahun" value="<?php echo date('Y'); ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label>Meter Awal</label>
                <input type="number" name="meter_awal" required>
            </div>
            <div class="form-group">
                <label>Meter Akhir</label>
                <input type="number" name="meter_akhir" required>
            </div>

            <button type="submit" name="simpan" class="btn btn-primary">Simpan Data</button>
        </form>
    </div>
</body>
</html>