```php
<?php
session_start();
include("config.php");

if(isset($_POST['login'])){

    $email = trim($_POST['email']);      
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn,$query);

    if($result && mysqli_num_rows($result) == 1){

        $user = mysqli_fetch_assoc($result);

        // verify hashed password
        if(password_verify($password, $user['password'])){

            $_SESSION['user_id'] = $user['id'];   // ✅ VERY IMPORTANT FIX
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];

            header("Location: dashboard.php");
            exit();

        }else{
            $error = "Invalid email or password";
        }

    }else{
        $error = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login - NodeHub</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card shadow">

<div class="card-header text-center">
<h4>NodeHub Login</h4>
</div>

<div class="card-body">

<?php
if(isset($error)){
echo "<div class='alert alert-danger'>$error</div>";
}
?>

<form method="POST">

<div class="mb-3">
<input type="email" name="email" class="form-control" placeholder="Email" required>
</div>

<div class="mb-3">
<input type="password" name="password" class="form-control" placeholder="Password" required>
</div>

<button type="submit" name="login" class="btn btn-primary w-100">
Login
</button>

</form>

<br>

<a href="register.php">Create Account</a>

</div>

</div>

</div>

</div>

</div>

</body>
</html>

