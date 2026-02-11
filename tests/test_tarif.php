<?php
// Melakukan Import Fungsi yang akan diuji
include '../includes/fungsi_tarif.php';

echo "<h2>Laporan Pengujian Unit (Unit Testing)</h2>";
echo "<table border='1' cellpadding='10' cellspacing='0'>";
echo "<tr style='background:#ccc'>
        <th>ID Test</th>
        <th>Skenario</th>
        <th>Input</th>
        <th>Ekspektasi</th>
        <th>Hasil Aktual</th>
        <th>Status</th>
      </tr>";

// --- FUNGSI BANTU UNTUK TESTING ---
function assertTest($id, $scenario, $input_ket, $expect, $actual) {
    // Logika Penentuan Lulus/Gagal
    $status = ($expect === $actual) ? "<b style='color:green'>PASSED</b>" : "<b style='color:red'>FAILED</b>";
    
    echo "<tr>
            <td>$id</td>
            <td>$scenario</td>
            <td>$input_ket</td>
            <td>$expect</td>
            <td>$actual</td>
            <td>$status</td>
          </tr>";
}

// --- EKSEKUSI TEST CASE ---

// TC-01: Pengujian Normal
$hasil_01 = hitungTagihan(100, 1500);
assertTest("TC-01", "Hitung Normal", "100 kWh * 1500", 150000, $hasil_01);

// TC-02: Pengujian Batas Nol
$hasil_02 = hitungTagihan(0, 1500);
assertTest("TC-02", "Hitung Nol", "0 kWh * 1500", 0, $hasil_02);

// TC-03: Pengujian Input Negatif (Skenario Error)
// Harapannya sistem menolak (return false/0), tapi karena kode belum divalidasi,
// fungsi akan mengembalikan nilai minus.
$hasil_03 = hitungTagihan(-50, 1500);
// Kita berekspektasi FALSE (Gagal), tapi fungsi akan mengembalikan -75000
assertTest("TC-03", "Cek Input Negatif", "-50 kWh * 1500", false, $hasil_03);

echo "</table>";
?>