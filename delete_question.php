<?php
include "config.php";
$id = $_GET['id'];
mysqli_query($conn,"DELETE FROM questions WHERE id=$id");
header("Location:view_questions.php");
?>