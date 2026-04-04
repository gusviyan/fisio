<?php
$conn = mysqli_connect("localhost","root","root","fisio");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

date_default_timezone_set('Asia/Bangkok');

// ambil parameter (A/B/C/D)
$p = strtoupper($_GET['p'] ?? 'A');

// validasi
$valid = ['T','D','G','O','W'];
if (!in_array($p, $valid)) $p = 'T';

// set prefix & label
$prefix = "F".$p;       // FA, FB, FC, FD
$label  = "FISIO ".$p;  // FISIO A, B, C, D
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>ANTRIAN <?= $label ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="refresh" content="10;url=index.html" />

<link rel="stylesheet" href="css/stylefisio.css">
</head>

<body>
<div class="overlay">

<?php

$hari = strtolower(date("l"));
$jamSekarang = date("H:i");

// JAM & KUOTA
if (in_array($hari, ["monday","tuesday","wednesday","thursday","friday"])) {
    $jamBuka = "06:45";
    $jamTutup = "23:59";
    $kuotaMaks = 200;
} elseif ($hari == "saturday") {
    $jamBuka = "06:45";
    $jamTutup = "23:59";
    $kuotaMaks = 200;
} else {
    $jamBuka = null;
}

// === MINGGU ===
if ($hari == "sunday") {
    echo "<div class='menu-box'>
            <div class='menu-option btn-large'>
                <h2>$label tutup hari Minggu</h2>
            </div>
          </div>";
    exit;
}

// === CEK JAM ===
if ($jamSekarang < $jamBuka || $jamSekarang > $jamTutup) {
    echo "<div class='menu-box'>
            <div class='menu-option btn-large'>
                <h2>Layanan Tutup</h2>
                <p>$jamBuka - $jamTutup</p>
            </div>
          </div>";
    exit;
}

// === PROSES AMBIL ===
if (isset($_GET['act']) && $_GET['act']=="rajal") {

    // 🔥 NOMOR PER PREFIX (FIX UTAMA)
    $cek = mysqli_query($conn, 
        "SELECT MAX(no_antrian) as last_no FROM tbl_fisio WHERE prefix='$prefix'"
    );
    if (!$cek) die(mysqli_error($conn));

    $data = mysqli_fetch_assoc($cek);
    $no = ($data['last_no'] ?? 0) + 1;

    if ($no > $kuotaMaks) {
        echo "<div class='menu-box'>
                <div class='menu-option btn-large'>
                    <h2>Kuota $label Habis</h2>
                </div>
              </div>";
    } else {

        mysqli_query($conn, "INSERT INTO tbl_fisio 
        (prefix, no_antrian, status, panggil, loket) 
        VALUES ('$prefix', $no, 0, 0, 0)");

        // format 3 digit (optional)
        $no_format = str_pad($no, 3, "0", STR_PAD_LEFT);

        echo "
        <div class='popup-overlay'>
            <div class='popup-box'>
                <h2>Antrian Fisioterapi</h2>
                <h3>$label</h3>
                <h1 style='font-size:4rem;'>$prefix$no_format</h1>
                <p>Silakan tunggu nomor Anda dipanggil</p>
            </div>
        </div>

        <script>
            let w = window.open('', 'PRINT', 'width=400,height=600');
            w.document.write('<center>');
            w.document.write('<h3>$label</h3>');
            w.document.write('<h1 style=\"font-size:60px;\">$prefix$no_format</h1>');
            w.document.write('</center>');
            w.print();
            w.close();

            setTimeout(()=>window.location.href='index.html',3000);
        </script>
        ";
    }

} else {

    echo "
    <div class='menu-box'>
        <a href='submenufisio.php?p=$p&act=rajal' class='menu-option btn-large'>
            AMBIL ANTRIAN $label
        </a>
    </div>
    <div class='bottom-box'>
        <a href='index.html' class='menu-option btn-small'>Kembali</a>
    </div>";
}

?>

</div>
</body>
</html>