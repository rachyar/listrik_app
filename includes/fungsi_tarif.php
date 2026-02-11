<?php
function hitungTagihan($meter_jumlah, $tarif_per_kwh) {
    // PERBAIKAN: Menambahkan Validasi
    if ($meter_jumlah < 0) {
        return false; // Mengembalikan false jika input tidak valid
    }
    
    return $meter_jumlah * $tarif_per_kwh;
}
?>