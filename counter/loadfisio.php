<?php
include "koneksi.php";

$filter = $_GET['filter'] ?? 'ALL';

$where = "WHERE panggil=1";

if($filter != "ALL"){
  $filterSafe = mysqli_real_escape_string($conn,$filter);
  $where .= " AND prefix='$filterSafe'";
}

$q = mysqli_query($conn,"
SELECT * FROM tbl_fisio 
$where 
ORDER BY id DESC LIMIT 1
");

if($r = mysqli_fetch_assoc($q)){
  $no = str_pad($r['no_antrian'],3,"0",STR_PAD_LEFT);

  echo "<h1 style='font-size:80px;'>{$r['prefix']}{$no}</h1>";

  if($r['status']==2){
    echo "<div style='color:orange;font-weight:bold;'>HOLD</div>";
  }

} else {
  echo "<h1>-</h1>";
}
?>