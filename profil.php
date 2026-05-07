<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <title>profil</title>
</head>
<body class="bg-white">
  <?php 
  include 'navbar.php';
  ?>
  <div class="profil bg-blue-200 flex justify-center items-center text-center py-2 px-10 w-auto h-screen">
    <section class=" bg-indigo-600 text-white p-5 rounded-lg shadow-lg flex justify-center items-center">
      <img src="./aset/IMG_2204 (2).jpg" alt="muhammad rifky" class="rounded-2xl w-50 h-auto">
      <div class="flex flex-col justify-center items-start ml-5">
        <p class="text-xl font-bold">Nama :Muhammad Rifky</p>
        <p class="text-xl font-bold mt-2">NPM :2410010072</p>
        <p class="text-xl font-bold mt-2">kelas :TI 4A Reg pagi Bjb</p>
      </div>
      </section>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>