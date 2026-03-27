<?php
session_start();

if(!isset($_SESSION['name'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>NodeHub Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f6f9;
}

.sidebar{
height:100vh;
background:#212529;
color:white;
padding-top:20px;
}

.sidebar a{
color:white;
text-decoration:none;
display:block;
padding:12px;
border-radius:6px;
}

.sidebar a:hover{
background:#343a40;
}

.card{
border:none;
}

</style>

</head>

<body>

<div class="container-fluid">

<div class="row">

<!-- Sidebar -->

<div class="col-md-2 sidebar">

<h4 class="text-center">NodeHub</h4>
<hr>

<a href="dashboard.php">Dashboard</a>

<a href="upload_notes.php">Upload Notes</a>

<a href="view_notes.php">View Notes</a>

<a href="upload_questions.php">Upload PYQs</a>

<a href="view_questions.php">View PYQs</a>

<hr>

<a href="logout.php" class="text-danger">Logout</a>

</div>

<!-- Main Content -->

<div class="col-md-10">

<nav class="navbar bg-white shadow-sm mb-4">

<div class="container-fluid">

<h5>Welcome <?php echo $_SESSION['name']; ?></h5>

</div>

</nav>

<div class="container">

<div class="row g-4">

<div class="col-md-3">

<div class="card shadow text-center p-3">

<h5>Upload Notes</h5>

<a href="upload_notes.php" class="btn btn-primary mt-2">Open</a>

</div>

</div>

<div class="col-md-3">

<div class="card shadow text-center p-3">

<h5>View Notes</h5>

<a href="view_notes.php" class="btn btn-success mt-2">Open</a>

</div>

</div>

<div class="col-md-3">

<div class="card shadow text-center p-3">

<h5>Upload PYQs</h5>

<a href="upload_questions.php" class="btn btn-warning mt-2">Open</a>

</div>

</div>

<div class="col-md-3">

<div class="card shadow text-center p-3">

<h5>View PYQs</h5>

<a href="view_questions.php" class="btn btn-info mt-2">Open</a>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</body>
</html>