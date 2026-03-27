<?php
if(isset($_GET['file'])){
    $file = $_GET['file'];
    $path = "uploads_questions/".$file;
    if(file_exists($path)){
        header('Content-Type: application/pdf');
        readfile($path);
        exit;
    } else {
        echo "File not found!";
    }
}
?>