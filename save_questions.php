<?php
include "config.php";

$branch = $_POST['branch'];
$semester = $_POST['semester'];
$subject = $_POST['subject'];
$year = $_POST['year'];
$exam_type = $_POST['exam_type'];

$file = $_FILES['file']['name'];
$temp = $_FILES['file']['tmp_name'];

move_uploaded_file($temp, "questions/".$file);

mysqli_query($conn,"INSERT INTO questions(branch,semester,subject,year,exam_type,file) VALUES('$branch','$semester','$subject','$year','$exam_type','$file')");

header("Location:view_questions.php");
?>