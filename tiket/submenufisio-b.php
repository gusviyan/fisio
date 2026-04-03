<?php
// === KONEKSI KHUSUS FISIO ===
$conn = mysqli_connect("localhost","root","root","fisio");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

date_default_timezone_set('Asia/Bangkok');

$prefix = "FA"; // FISIO D
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>ANTRIAN FISIO D</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="refresh" content="10;url=index.html" />

<link rel="stylesheet" href="css/stylecs.css">
</head>

<body>

<div class="overlay">
<?php

$hari = strtolower(date("l"));
$jamSekarang = date("H:i");

// ================= JAM & KUOTA =================
if (in_array($hari, ["monday","tuesday","wednesday","thursday","friday"])) {
    $jamBuka = "06:45";
    $jamTutup = "14:00";
    $kuotaMaks = 100;
} elseif ($hari == "saturday") {
    $jamBuka = "06:45";
    $jamTutup = "10:00";
    $kuotaMaks = 30;
} else {
    $jamBuka = null;
}

// ================= CEK MINGGU =================
if ($hari == "sunday") {
    echo "
    <div class='menu-box'>
        <div class='menu-option btn-large'>
            <h2>Fisioterapi tutup hari Minggu</h2>
        </div>
    </div>
    <div class='bottom-box'>
        <a href='index.html' class='menu-option btn-small'>Kembali</a>
    </div>";
    exit;
}

// ================= CEK JAM =================
if ($jamSekarang < $jamBuka || $jamSekarang > $jamTutup) {
    echo "
    <div class='menu-box'>
        <div class='menu-option btn-large'>
            <h2>Layanan Tutup</h2>
            <p>$jamBuka - $jamTutup</p>
        </div>
    </div>
    <div class='bottom-box'>
        <a href='index.html' class='menu-option btn-small'>Kembali</a>
    </div>";
    exit;
}

// ================= PROSES AMBIL =================
if (isset($_GET['act']) && $_GET['act']=="rajal") {

    // hitung nomor khusus prefix FD
    $cek = mysqli_query($conn, "SELECT COUNT(*) as total FROM tbl_fisio WHERE prefix='$prefix'");
    if (!$cek) die("Query error: " . mysqli_error($conn));

    $data = mysqli_fetch_assoc($cek);
    $no = ($data['total'] ?? 0) + 1;

    // cek kuota
    if ($no > $kuotaMaks) {
        echo "
        <div class='menu-box'>
            <div class='menu-option btn-large'>
                <h2>Kuota Fisioterapi D Habis</h2>
            </div>
        </div>
        <div class='bottom-box'>
            <a href='index.html' class='menu-option btn-small'>Kembali</a>
        </div>";
    } else {

        // insert data
        $insert = mysqli_query($conn, "INSERT INTO tbl_fisio 
        (prefix, no_antrian, status, panggil, loket) 
        VALUES ('$prefix', $no, 0, 0, 0)");

        if (!$insert) die("Insert error: " . mysqli_error($conn));

        // popup + print
        echo "
        <div class='popup-overlay'>
            <div class='popup-box'>
                <h2>Antrian Fisioterapi</h2>
                <h3>FISIO D</h3>
                <h1 style='font-size:4rem;'>$prefix$no</h1>
                <p>Silakan tunggu nomor Anda dipanggil</p>
            </div>
        </div>

        <script>
            let w = window.open('', 'PRINT', 'width=400,height=600');
            w.document.write('<html><body>');
            w.document.write('<center>');
            w.document.write('<h3>FISIOTERAPI D</h3>');
            w.document.write('<h1 style=\"font-size:60px;\">$prefix$no</h1>');
            w.document.write('<p>Silakan tunggu nomor Anda dipanggil</p>');
            w.document.write('</center>');
            w.document.write('</body></html>');
            w.document.close();
            w.focus();
            w.print();
            w.close();

            setTimeout(()=>window.location.href='index.html',3000);
        </script>
        ";
    }

} else {

    // tombol ambil antrian
    echo "
    <div class='menu-box'>
        <a href='submenufisio-b.php?act=rajal' class='menu-option btn-large'>
            AMBIL ANTRIAN FISIO B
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