<?php include "nav.php"; include "database.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Utama</title>
</head>
<body>
    <div class="container mt-4">

<div class="card shadow">
<div class="card-body">

<h4>Booking Antrian Pasien</h4>
<hr>

<a href="tambahrs.php" class="btn btn-success mb-3">+ Tambah Booking</a>

<form class="row g-2 mb-3" method="get">

<div class="col-md-4">
<select name="dokter" class="form-select">
<option value="">Semua Dokter</option>
<?php
// $dokter = isset($_GET['dokter']) ? $_GET['dokter'] : '';
// $tgl    = isset($_GET['tgl']) ? $_GET['tgl'] : '';

$d=$conn->query("SELECT * FROM dokter");
while($r=$d->fetch_assoc()){
 echo "<option value='$r[id]'>$r[nama]</option>";
}
?>
</select>
</div>

<div class="col-md-3">
<input type="date" name="tgl" class="form-control">
</div>

<div class="col-md-2">
<button class="btn btn-primary w-100">Filter</button>
</div>

<div class="col-md-2">
<a href="dashboard.php" class="btn btn-secondary w-100">Reset</a>
</div>

</form>

<table class="table table-striped table-bordered">
<tr class="table-primary">
<th>Tanggal</th>
<th>Dokter</th>
<th>Poli</th>
<th>No</th>
<th>Estimasi</th>
<th>Sumber</th>
</tr>


<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
error_reporting(E_ALL);

$dokter = $_GET['dokter'] ?? '';
$tgl    = $_GET['tgl'] ?? '';

// $sql = "
// SELECT b.*, d.nama AS nama_dokter, d.poli
// FROM booking b
// JOIN dokter d ON b.dokter_id = d.id
// WHERE 1=1
// ";

$sql = "
SELECT 
    b.tanggal,
    b.nomor_antrian,
    b.sumber,
    d.nama AS nama_dokter,
    d.poli,
    (
        TIMESTAMP(b.tanggal, '08:30:00')
        + INTERVAL ((b.nomor_antrian - 1) * 6) MINUTE
    ) AS estimasi_fix
FROM booking b
JOIN dokter d ON b.dokter_id = d.id
WHERE 1=1
";

if ($dokter != '') {
    $sql .= " AND b.dokter_id = '$dokter'";
}

if ($tgl != '') {
    $sql .= " AND b.tanggal = '$tgl'";
}

$sql .= " ORDER BY b.tanggal, b.dokter_id, b.nomor_antrian";
$q = $conn->query($sql);
// $q = $conn->query("
// SELECT b.*, d.nama AS nama_dokter, d.poli
// FROM booking b
// JOIN dokter d ON b.dokter_id = d.id
// ORDER BY b.tanggal, b.dokter_id, b.nomor_antrian
// ");

echo "<h2>DAFTAR ANTRIAN</h2>";

while($r = $q->fetch_assoc()){
    echo "
    <tr>
<td>$r[tanggal]</td>
<td>$r[nama_dokter]</td>
<td>$r[poli]</td>
<td>".str_pad($r['nomor_antrian'],3,'0',STR_PAD_LEFT)."</td>
<td>$r[estimasi_fix]</td>
<td>$r[sumber]</td>
</tr>";

  
}
?>



</table>

</div>
</div>

</div>
</body>
</html>


