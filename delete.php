<?php
include "config.php";

$id = $_GET['id'];
$type = $_GET['type'];

if($type == "note"){
    $query = mysqli_query($conn, "SELECT * FROM notes WHERE id='$id'");
    $row = mysqli_fetch_assoc($query);

    unlink("uploads/".$row['filename']); // delete file

    mysqli_query($conn, "DELETE FROM notes WHERE id='$id'");
    header("Location: view_notes.php");
}

if($type == "question"){
    $query = mysqli_query($conn, "SELECT * FROM previous_questions WHERE id='$id'");
    $row = mysqli_fetch_assoc($query);

    unlink("uploads_questions/".$row['filename_question']);
    unlink("uploads_questions/".$row['filename_answer']);

    mysqli_query($conn, "DELETE FROM previous_questions WHERE id='$id'");
    header("Location: view_questions.php");
}
?>