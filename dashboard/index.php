<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Antrian RS Permata Pamulang</title>
  <link rel="stylesheet" href="./css/style.css"> <!-- gunakan css lama yang sudah dipakai -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function loadFisio() {
  $("#fa").load("load_fisio_dash.php?prefix=FA");
  $("#fb").load("load_fisio_dash.php?prefix=FB");
  $("#fc").load("load_fisio_dash.php?prefix=FC");
  $("#fd").load("load_fisio_dash.php?prefix=FD");
}

$(function(){
  loadFisio(); // ✅ FIX
  setInterval(loadFisio, 3000); // ✅ FIX
});
</script>
  </script>
</head>
<body>
  <header>
    <img src="./images/logo.png" alt="Logo RS" style="height:40px;">
    <h1>Antrian RS Permata Pamulang</h1>
  </header>

  <div class="main">
    <!-- Kolom kiri -->
    <div class="left">
      <div class="box">
        <h1>FISIO A</h1>
        <div id="fa">-</div>
      </div>
      <div class="box">
        <h1>FISIO B</h1>
        <div id="fb">-</div>
      </div>
      <div class="box">
        <h1> </h1>
        <div ></div>
      </div>
    </div>

    <!-- Kolom kanan -->
    <div class="right">
      <div class="box image-box">
        <img src="./images/picture.jpeg" alt="Informasi RS">
      </div>
      <div class="bottom-row">
        <div class="box">
          <h1>FISIO C</h1>
          <div id="fc">-</div>
        </div>
        <div class="box">
          <h1>FISIO D</h1>
          <div id="fd">-</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Running text -->
  <div class="marquee">
    <span>Selamat datang di RS Permata Pamulang • Informasi: Loket BPJS buka pukul 08.00 - 16.00 WIB • Silahkan ambil antrian baru jika terlewat 3 nomor</span>
  </div>
</body>
</html>
