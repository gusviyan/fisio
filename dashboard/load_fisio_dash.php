<?php
include "koneksi.php";

$prefix = $_GET['prefix'] ?? 'FT';

$q = mysqli_query($conn,"
SELECT * FROM tbl_fisio 
WHERE prefix='$prefix' 
AND (panggil=1 OR status=1)
ORDER BY id DESC 
LIMIT 1
");

if($r = mysqli_fetch_assoc($q)){

    $no = str_pad($r['no_antrian'], 3, "0", STR_PAD_LEFT);

    echo "<div style='font-size:60px;font-weight:bold;'>
            {$r['prefix']}{$no}
          </div>";

    if($r['status']==2){
        echo "<div style='color:orange;'>HOLD</div>";
    }

}else{
    echo "<div style='font-size:40px;'>-</div>";
}
?>