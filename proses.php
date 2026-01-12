<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


<?php
include "database.php";

//ini harusnya dokter_id lihat di index.php tidak konsisten 
$dokter  = $_POST['dokter'] ?? null;   // dari <select name="dokter">
//ini harusnya tanggal lihat di index.php tidak konsisten 
$tgl = $_POST['tgl'] ?? null;      // dari <input name="tgl">
$sumber  = $_POST['sumber'] ?? null;
$admin_id = $_POST['admin_id'] ?? null;

if(!$dokter || !$tgl || !$sumber){
    die("Data tidak lengkap. Pastikan dokter, tanggal dan sumber diisi.");
}

// CARI NOMOR TERAKHIR
$q = $conn->query("
    SELECT MAX(nomor_antrian) AS max_no 
    FROM booking 
    WHERE dokter_id='$dokter' AND tanggal='$tgl'
");

$d = $q->fetch_assoc();
$no = $d['max_no'] ? $d['max_no'] + 1 : 1;

// SIMPAN DATA
$conn->query("INSERT INTO booking (dokter_id,tanggal,nomor_antrian,sumber,admin_id)
VALUES ('$dokter','$tgl','$no','$sumber','$admin_id')
");

// DAPATKAN ID BOOKING
$id = $conn->insert_id;

// AMBIL DATA DOKTER
$dok = $conn->query("SELECT * FROM dokter WHERE id='$dokter'")->fetch_assoc();

// JAM MULAI = JAM PRAKTEK + 30 MENIT
// $start = strtotime($dok['jam_mulai']." +30 minutes");

// HITUNG ESTIMASI BERDASAR TANGGAL BOOKING
$jam_mulai = $tgl . ' 08:30:00';
$estimasi  = date(
    'Y-m-d H:i:s',
    strtotime($jam_mulai . " + " . (($no - 1) * 6) . " minutes")
);

// ESTIMASI = START + (no-1)*6 menit
// $estimasi = date("Y-m-d H:i:s", $start + (($no-1)*6*60));

// UPDATE ESTIMASI
$conn->query("
UPDATE booking 
SET estimasi_waktu='$estimasi' 
WHERE  id ='$id'
");

echo "<center>";
echo "<h3>BOOKING BERHASIL</h3>";
echo "Nomor Antrian : ".str_pad($no,3,'0',STR_PAD_LEFT)."<br>";
echo "Estimasi Dilayani : ".$estimasi."<br>";
echo "<a href='dashboard.php'>Kembali</a>";
echo "<br>";
echo "<br>";
echo "<a href='print.php?id=$id' target='_blank'>Cetak No Booking</a>";
echo "</center>";
?>



