<?php
session_start(); // Wajib di baris paling atas
require_once 'logic.php';

if (isset($_POST['proses'])) {
    $nama  = htmlspecialchars($_POST['nama']);
    $npm   = htmlspecialchars($_POST['NPM']);
    $absen = floatval($_POST['nilaiAbsensi']);
    $tugas = floatval($_POST['nilaiTugas']);
    $uts   = floatval($_POST['nilaiUTS']);
    $uas   = floatval($_POST['nilaiUAS']);

    // Validasi
    $status_validasi = validasiNilai(['Absen' => $absen, 'Tugas' => $tugas, 'UTS' => $uts, 'UAS' => $uas]);

    if ($status_validasi === true) {
        // Hitung Logika
        $nilai_akhir = hitungNilaiAkhir($absen, $tugas, $uts, $uas);
        $predikat    = tentukanPredikat($nilai_akhir);
        $hasil       = tentukanStatus($nilai_akhir);
        $warna       = ($hasil == "LULUS") ? "text-green-600" : "text-red-600";

        // SIMPAN KE SESSION agar bisa dibaca di file lain
        $_SESSION['hasil_penilaian'] = [
            'nama' => $nama,
            'npm' => $npm,
            'nilai_akhir' => $nilai_akhir,
            'predikat' => $predikat,
            'hasil' => $hasil,
            'warna' => $warna
        ];

        // PINDAH HALAMAN SECARA OTOMATIS
        header("Location: view_output.php");
        exit(); 
    } else {
        echo "<script>alert('$status_validasi'); window.history.back();</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <title>app</title>
</head>
<body>
  <?php
  include 'navbar.php';
  ?>
  <div class="bg-blue-200 flex items-center justify-center h-screen w-auto ">
    <div class="bg-indigo-600 p-5 text-white  justify-center text-start flex shadow-2xl rounded-lg">
      <form action="app.php" method="POST" class="grid grid-cols-2 gap-2">
        
        <label for="nama"class="font-semibold">Nama</label>
        <input type="text" name="nama" placeholder="masukkan nama lengkap.." class="rounded-lg p-1 bg-white text-black shadow-lg w-60" required>
        
        <label for="NPM"class="font-semibold">NPM</label>
        <input type="text" name="NPM" placeholder="masukkan NPM.." class="rounded-lg p-1 bg-white text-black shadow-lg w-60" required>
        
        
        <label for="nilaiAbsensi"class="font-semibold">Nilai Absensi</label>
        <input type="text" name="nilaiAbsensi" placeholder="...." class="rounded-lg p-1 bg-white text-black shadow-lg w-60" required>
        
        
        <label for="nilaiTugas"class="font-semibold">Nilai Tugas</label>
        <input type="text" name="nilaiTugas" placeholder="...." class="rounded-lg p-1 bg-white text-black shadow-lg w-60" required>
        
        
        <label for="nilaiUTS"class="font-semibold">Nilai UTS</label>
        <input type="text" name="nilaiUTS" placeholder="...." class="rounded-lg p-1 bg-white text-black shadow-lg w-60"required>
        
        
        <label for="nilaiUAS"class="font-semibold">Nilai UAS</label>
        <input type="text" name="nilaiUAS" placeholder="...." class="rounded-lg p-1 bg-white text-black shadow-lg w-60 " required>
        <div class="items-center flex gap-2 justify-center col-span-2 mt-3 ">
          <button type="submit" name="proses" class="bg-yellow-300 text-black w-20 items-center p-2 rounded-full">Proses</button>
          <button type="reset" class="bg-red-500 text-white w-20 items-center p-2 rounded-full">Reset</button>
        </div>
        </form>
    </div>
</div>
 <?php include 'footer.php'; ?>
</body>
</html>