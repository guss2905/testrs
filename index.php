<?php include "database.php"; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <title>Document</title>
</head>
<body>
    
<form method="post" action="proses.php">

Dokter :
<select name="dokter_id">
<?php
$dok = $conn->query("SELECT * FROM dokter");
while($r=$dok->fetch_assoc()){
    echo "<option value='$r[id]'>$r[nama] - Poli $r[poli]</option>";
}
?>
</select><br><br>

Tanggal :
<input type="date" name="tanggal" required><br><br>

Sumber Booking :
<select name="sumber">
<option value="online">Online</option>
<option value="onsite">Onsite</option>
<option value="petugas">Petugas</option>
</select><br><br>

<button type="submit">Booking</button>

</form>

</body>
</html>