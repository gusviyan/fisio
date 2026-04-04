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

$filters = [
  "ALL" => "Semua",
  "FT"  => "Tindakan Konsultasi",
  "FD"  => "Tindakan Dokter",
  "FG"  => "Fisio Pagi",
  "FO"  => "Tindakan Okupasi",
  "FW"  => "Terapi Wicara"
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Counter Fisio</title>

<script src="index_files/jquery.min.js"></script>
<link rel="stylesheet" href="stylefisio.css">

<script>
$(function(){ 
  loadSidebar();
  $('#auto').load('load_fisio.php?filter=<?= $filter ?>'); 

  setInterval(()=>{
    $('#auto').load('load_fisio.php?filter=<?= $filter ?>');
  },2000); 
});

// reload sidebar
function loadSidebar(){
  $(".sidebar").load("counterfisio.php .sidebar > *");
}

// HOLD
function holdRow(id){
  fetch(`aksi_panggil.php?act=hold&id=${id}`)
  .then(()=>{
    loadSidebar(); // refresh sidebar
  });
}

// CLEAR
function clearRow(id){
  fetch(`aksi_panggil.php?act=clear&id=${id}`)
  .then(()=>{
    loadSidebar();
  });
}
</script>

</head>

<body>
<div class="container">

<!-- SIDEBAR -->
<div class="sidebar glass">
<h2>ANTRIAN FISIOTERAPI</h2>

<div class="filter-box">
<?php
foreach($filters as $kode => $label){
  $active = ($filter==$kode) ? "active" : "";

  echo "<a href='?filter=$kode'>
    <button class='$active'>
      <div class='kode'>$kode</div>
    </button>
  </a>";
}
?>
</div>

<p>
Filter: 
<b>
<?= $filter ?>
<?= ($filter!="ALL") ? " - ".$filters[$filter] : "" ?>
</b>
</p>

<table class="table">
<tr>
  <th>No</th>
  <th>Antrian</th>
  <th>Status</th>
  <th>Aksi</th>
</tr>

<?php
$where = "WHERE (status=0 OR status=2) AND panggil=0";
if($filter != "ALL") $where .= " AND prefix='$filter'";

$q = query("SELECT * FROM tbl_fisio $where ORDER BY id ASC LIMIT 50");

$no_urut = 1;

while($r=mysqli_fetch_assoc($q)){
  $no = str_pad($r['no_antrian'],3,"0",STR_PAD_LEFT);
  $isHold = ($r['status']==2);

  echo "<tr>
    <td>$no_urut</td>
    <td>{$r['prefix']}{$no}</td>
    <td>".($isHold?"<span class='badge-hold'>HOLD</span>":"")."</td>
    <td>
      <a href='counterfisio.php?act=call&id={$r['id']}&filter=$filter'>
        <button class='btn-call'>Call</button>
      </a>
    </td>
  </tr>";

  $no_urut++;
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

  $p = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM tbl_fisio WHERE id=$id"
  ));

  if($p){

    $prefix = $p['prefix'];

    mysqli_query($conn,
      "UPDATE tbl_fisio SET panggil=0 WHERE prefix='$prefix' AND panggil=1"
    );

    mysqli_query($conn,
      "UPDATE tbl_fisio SET panggil=1 WHERE id=$id"
    );

    $no = str_pad($p['no_antrian'],3,"0",STR_PAD_LEFT);

    echo "<h1>{$prefix}{$no}</h1>";

    if($p['status']==2){
      echo "<div class='badge-hold'>ANTRIAN HOLD</div>";
    }

    echo "<div class='actions'>

      <button class='btn-hold' onclick='holdRow($id)'>Hold</button>

      <button class='btn-clear' onclick='clearRow($id)'>Clear</button>

      <button class='btn-audio'
        onclick='playAudio({$p['no_antrian']},\"{$prefix}\",{$id})'>
        🔊 Audio
      </button>

    </div>";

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
</html>