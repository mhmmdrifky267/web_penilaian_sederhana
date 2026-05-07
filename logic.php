<?php
function validasiNilai(array $data_nilai) {
    foreach ($data_nilai as $key => $val) {
        if ($val < 0 || $val > 100 || !is_numeric($val)) {
            return "Error: Nilai $key tidak valid!";
        }
    }
    return true;
}

function hitungNilaiAkhir(float $absen, float $tugas, float $uts, float $uas): float {
    return ($absen * 0.1) + ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.4);
}

function tentukanPredikat(float $nilai): string {
    if ($nilai >= 80) return "A";
    if ($nilai >= 70) return "B";
    if ($nilai >= 60) return "C";
    if ($nilai >= 50) return "D";
    return "E";
}

function tentukanStatus(float $nilai): string {
    if ($nilai >= 70) return "LULUS";
    if ($nilai >= 60) return "MENGULANG";
    return "TIDAK LULUS";
}
?>