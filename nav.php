<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


<?php session_start(); if(!isset($_SESSION['admin'])) header("location:login.php"); ?>

<nav class="navbar navbar-dark bg-primary">
<div class="container">
<a class="navbar-brand">APLIKASI ANTRIAN</a>

<span class="text-white">
Hi, <?= $_SESSION['admin'] ?> |
<a href="logout.php" class="text-white">Logout</a>
</span>

</div>
</nav>
