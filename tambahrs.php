<?php include "nav.php"; include "database.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Booking</title>
</head>
<body>
    <div class="container mt-4">

<div class="card shadow">
<div class="card-body">

<h4>Tambah Booking</h4>
<hr>

<form method="post" class="row g-3">

<div class="col-md-6">
<label>Dokter</label>

<select name="dokter" class="form-select">
<?php
$d=$conn->query("SELECT * FROM dokter");
while($r=$d->fetch_assoc()){
 echo "<option value='$r[id]'>$r[nama] - $r[poli]</option>";
}
?>
</select>
</div>

<div class="col-md-4">
<label>Tanggal</label>
<input type="date" class="form-control" name="tgl">
</div>

<div class="col-md-4">
<label>Sumber</label>
<select name="sumber" class="form-select">
<option value="no">Pilih</option>
<option value="online">Online</option>
<option value="onsite">Onsite</option>
<option value="petugas">Petugas</option>
</select>
</div>

<div class="col-12">
<button class="btn btn-primary">Simpan</button>
</div>

</form>

<?php include "proses.php"; ?>

</div>
</div>

</div>

</body>
</html>
