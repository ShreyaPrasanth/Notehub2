<?php
include("config.php");

if(isset($_POST['register'])){

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (name,email,password)
VALUES ('$name','$email','$hashedPassword')";

if(mysqli_query($conn,$sql)){
$message = "Registration successful. You can login now.";
}else{
$message = "Error creating account.";
}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Register - NodeHub</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card shadow">

<div class="card-header text-center">
<h4>Create Account</h4>
</div>

<div class="card-body">

<?php
if(isset($message)){
echo "<div class='alert alert-info'>$message</div>";
}
?>

<form method="POST">

<div class="mb-3">
<input type="text" name="name" class="form-control" placeholder="Name" required>
</div>

<div class="mb-3">
<input type="email" name="email" class="form-control" placeholder="Email" required>
</div>

<div class="mb-3">
<input type="password" name="password" class="form-control" placeholder="Password" required>
</div>

<button type="submit" name="register" class="btn btn-success w-100">
Register
</button>

</form>

<br>

<a href="login.php">Already have an account? Login</a>

</div>

</div>

</div>

</div>

</div>

</body>
</html>