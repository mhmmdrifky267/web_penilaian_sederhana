<?php
session_start();


$data = $_SESSION['hasil_penilaian'] ?? null;

$nama        = $data['nama'] ?? 'PENGGUNA';
$npm         = $data['npm'] ?? '-';
$nilai_akhir = $data['nilai_akhir'] ?? 0.0;
$predikat    = $data['predikat'] ?? '-';
$hasil       = $data['hasil'] ?? '-';
$warna       = $data['warna'] ?? 'text-gray-600';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Hasil Penilaian</title>
</head>
<body>
  
  <div class="bg-blue-200 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-lg shadow-2xl w-full max-w-md border-t-8 border-indigo-600 text-center">
        <h2 class="text-xl font-bold mb-4">Informasi Hasil Penilaian</h2>
        
        <p class="mb-1 text-gray-700">Hallo, <span class="font-bold uppercase"><?php echo $nama; ?></span> (<?php echo $npm; ?>)</p>
        <p class="mb-6">Status Anda: <span class="font-extrabold <?php echo $warna; ?>"><?php echo $hasil; ?></span></p>

        <table class="w-full text-left border-collapse border border-gray-200">
            <tr>
                <td class="p-2 border border-gray-200 bg-gray-50 font-semibold">Nilai rata-rata</td>
                <td class="p-2 border border-gray-200 font-bold"><?php echo number_format($nilai_akhir, 1); ?></td>
            </tr>
            <tr>
                <td class="p-2 border border-gray-200 bg-gray-50 font-semibold">Predikat</td>
                <td class="p-2 border border-gray-200 font-bold"><?php echo $predikat; ?></td>
            </tr>
            <tr>
                <td class="p-2 border border-gray-200 bg-gray-50 font-semibold">Keterangan</td>
                <td class="p-2 border border-gray-200 font-bold <?php echo $warna; ?>"><?php echo $hasil; ?></td>
            </tr>
          </table>
          
          <button onclick="window.history.back()" class="mt-6 bg-indigo-600 text-white px-6 py-2 rounded-full hover:bg-indigo-700 transition">
            Kembali
          </button>
        </div>
      </div>
      <?php include 'footer.php'; ?>
    </body>
</html>