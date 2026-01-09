<?php
$conn = new mysqli("localhost","root","","rs_mata");

$id = $_GET['id'] ?? 0;

$q = $conn->query("
SELECT booking.*, dokter.nama AS nama_dokter
FROM booking 
LEFT JOIN dokter ON dokter.id = booking.dokter_id
WHERE booking.id='$id'
");

$d = $q->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Cetak Struk</title>

<style>

body{
    font-family: Arial;
    width: 220px;      /* ukuran 58mm */
    margin: 0 auto;
}

.center{text-align:center}
.small{font-size:12px}
.big{font-size:18px;font-weight:bold}
.bold{font-weight:bold}
.line{
    border-top:1px dashed #000;
    margin:8px 0;
}
</style>
</head>

<body onload="window.print();">

<!-- HEADER -->
<div class="center big">
RS MATA ACHMAD WARDI
</div>

<div class="center">
BWI DD - MAW
</div>

<div class="line"></div>

<!-- NOMOR ANTRIAN -->
<div class="center">
Nomor Antrian
<div class="big">
<?php echo str_pad($d['nomor_antrian'],3,'0',STR_PAD_LEFT); ?>
</div>
</div>

<div class="line"></div>

<!-- DETAIL -->
<div class="center small">
Nama Pasien<br>
<span class="bold"><?php echo $d['nama_pasien'] ?? '-'; ?></span>
</div>

<div class="center small">
Dokter<br>
<span class="bold"><?php echo $d['nama_dokter']; ?></span>
</div>

<div class="center small">
Tanggal<br>
<span class="bold">
<?php echo date('d-m-Y',strtotime($d['tanggal'])); ?>
</span>
</div>

<!-- ESTIMASI -->
<?php if(!empty($d['estimasi_waktu'])){ ?>
<div class="center small">
Estimasi Jam Dilayani<br>
<span class="bold">
<?php echo date('H:i',strtotime($d['estimasi_waktu'])); ?> WIB
</span>
</div>
<?php } ?>

<div class="center small">
Sumber Booking<br>
<span class="bold"><?php echo $d['sumber']; ?></span>
</div>

<div class="line"></div>

<!-- QR CODE -->
<div class="center">
<img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=https://contoh.com/cek/<?php echo $id; ?>">
</div>

<div class="line"></div>

<!-- FOOTER -->
<div class="center small">
Informasi & Pendaftaran<br>
<b>Telp: 0254-xxxxxxx</b>
</div>

<div class="center small">
Terima Kasih Telah Berkunjung
</div>

<script>
// auto close setelah print
// window.onafterprint = function(){
//     window.close();
// }
// </script>

</body>
</html>


