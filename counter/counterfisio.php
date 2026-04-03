<?php
include "koneksi.php";

function query($sql){ 
  global $conn; 
  $res=mysqli_query($conn,$sql); 
  if(!$res) die(mysqli_error($conn)); 
  return $res; 
}

$act    = $_GET['act'] ?? '';
$filter = $_GET['filter'] ?? 'ALL';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Counter Fisio</title>

<script src="index_files/jquery.min.js"></script>
<link rel="stylesheet" href="stylefisio.css">

<script>
$(function(){ 
  $('#auto').load('load_fisio.php?filter=<?= $filter ?>'); 
  setInterval(()=>$('#auto').load('load_fisio.php?filter=<?= $filter ?>'),2000); 
});
</script>

<style>
.hold { background: rgba(255,165,0,0.2); }
.badge-hold {
  background: orange;
  color: black;
  padding: 3px 8px;
  border-radius: 6px;
  font-size: 12px;
}
</style>
</head>

<body>
<div class="container">

<!-- SIDEBAR -->
<div class="sidebar glass">
<h2>ANTRIAN FISIOTERAPI</h2>

<div class="filter-box">
<?php
$filters = ["ALL","FA","FB","FC","FD"];
foreach($filters as $f){
  $active = ($filter==$f) ? "active" : "";
  echo "<a href='?filter=$f'><button class='$active'>$f</button></a>";
}
?>
</div>

<p>Filter: <b><?= $filter ?></b></p>

<table class="table">
<tr><th>No</th><th>Status</th><th>Aksi</th></tr>

<?php
$where = "WHERE status IN (0,2)";
if($filter != "ALL") $where .= " AND prefix='$filter'";

$q = query("SELECT * FROM tbl_fisio $where ORDER BY id ASC");

while($r=mysqli_fetch_assoc($q)){
  $no = str_pad($r['no_antrian'],3,"0",STR_PAD_LEFT);
  $isHold = ($r['status']==2);

  echo "<tr class='".($isHold?"hold":"")."'>
    <td>{$r['prefix']}{$no}</td>
    <td>".($isHold?"<span class='badge-hold'>HOLD</span>":"")."</td>
    <td>
      <a href='counterfisio.php?act=call&id={$r['id']}&filter=$filter'>
        <button>Panggil</button>
              <a href='counterfisio.php?act=clear&id={$r['id']}&filter=$filter'>
        <button>Clear</button>
      </a>
    </td>
  </tr>";
}
?>
</table>
</div>

<!-- MAIN -->
<div class="main">

<div class="next-box glass">
<h2>CALLER</h2>
<div id="auto"></div>
</div>

<div class="display-antrian glass">
<?php
if($act=="call"){

  $id = intval($_GET['id']);

  // ambil data dulu
  $p = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM tbl_fisio WHERE id=$id"
  ));

  if($p){

    $prefix = $p['prefix'];

    // ✅ reset hanya prefix ini
    mysqli_query($conn,
      "UPDATE tbl_fisio SET panggil=0 WHERE prefix='$prefix'"
    );

    // set yang dipanggil
    mysqli_query($conn,
      "UPDATE tbl_fisio SET panggil=1 WHERE id=$id"
    );

    $no = str_pad($p['no_antrian'],3,"0",STR_PAD_LEFT);

    echo "<h1>{$prefix}{$no}</h1>";

    if($p['status']==2){
      echo "<div class='badge-hold'>ANTRIAN HOLD</div>";
    }

    echo "<div class='actions'>
      <form method=POST action='aksi_panggil.php?act=clear&id=$id'>
        <button>Clear</button>
      </form>

      <form method=POST action='aksi_panggil.php?act=hold&id=$id'>
        <button>Hold</button>
      </form>

      <button onclick='playAudio({$p['no_antrian']},\"{$prefix}\")'>
        Play Audio
      </button>
    </div>";

  } else {
    echo "<h1>Data tidak ditemukan</h1>";
  }

} else {
  echo "<h1>Silakan pilih nomor</h1>";
}
?>
</div>

</div>
</div>

<audio id="container" autoplay></audio>
<script src="audiofisio.js"></script>

</body>

  <!-- ==== Footer ==== -->
<footer class="glass-footer">
      <a href=https://gusviyan.github.io/portofolio/ target="_blank" rel="noopener noreferrer">© 2026 Gusviyan - IT Dept RS Permata Pamulang | All Rights Reserved</a>
</footer>
</body>
</html>
</html>