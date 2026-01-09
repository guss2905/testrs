<?php session_start(); include "database.php"; 

// $admin_id = $_SESSION['admin_id'];

?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN ADMIN</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<div class="container">
		<form action="" method="POST" class="login-email">
			<p class="login-text" style="font-size: 2rem; font-weight: 800;">Login</p>
			<div class="input-group">
				<input type="user" placeholder="Username" name="user"required>
			</div>
			<div class="input-group">
				<input type="password" placeholder="Password" name="pass" required>
			</div>
			<div class="input-group">
				<button name="submit" class="btn">Login</button>
			</div>
		</form>
	</div>

    <!-- <div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-4">

<div class="card shadow">
<div class="card-body">

<h4 class="text-center">LOGIN ADMIN</h4>
<hr>

<form method="post">

<input class="form-control mb-3" name="user" placeholder="Username">

<input class="form-control mb-3" type="password" name="pass" placeholder="Password">

<button class="btn btn-primary w-100">Login</button>

</form> -->

<?php
if($_POST){
  $u=$_POST['user'];
  $p=md5($_POST['pass']);

  $q=$conn->query("SELECT * FROM admin WHERE username='$u' AND password='$p'");

  if($q->num_rows){
    $_SESSION['admin']=$u;
    header("location: dashboard.php");
  } else {
    echo "<div class='alert alert-danger mt-3'>Login gagal</div>";
  }
}
?>

</div>
</div>

</div>
</div>
</div>

</body>
</html>
