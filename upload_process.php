<?php
session_start();
include("config/db.php");

$title = $_POST['title'];
$subject = $_POST['subject'];
$semester = $_POST['semester'];

// Get user id from session
$uploaded_by = $_SESSION['user_id'];

$file = $_FILES['file']['name'];
$temp = $_FILES['file']['tmp_name'];

// Move file to uploads folder
move_uploaded_file($temp,"uploads/".$file);

// Correct SQL query
$query = "INSERT INTO notes(title,subject,semester,filename)
VALUES ('$title','$subject','$semester','$file')";

// Execute query
mysqli_query($conn,$query);

// Redirect to viewnotes.php
header("Location: viewnotes.php");
?>