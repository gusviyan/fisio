<?php
include "koneksi.php";

$act = $_GET['act'] ?? '';
$id  = intval($_GET['id'] ?? 0);

if($act=="clear"){
  mysqli_query($conn,"UPDATE tbl_fisio SET status=1, panggil=1 WHERE id=$id");
}

elseif($act=="hold"){
  mysqli_query($conn,"UPDATE tbl_fisio SET status=2, panggil=0 WHERE id=$id");
}

header("Location: counterfisio.php");
exit;
?>