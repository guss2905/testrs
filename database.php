<?php
$conn = new mysqli("localhost","root","","rs_mata");

if($conn->connect_error){
    die("Terhubung dengan database Gagal!: " . $conn->connect_error);
}

date_default_timezone_set("Asia/Jakarta");
?>