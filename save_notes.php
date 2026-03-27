<?php
include "config.php";

// Check if form submitted
if(isset($_POST['branch'], $_POST['semester'], $_POST['subject'], $_POST['title'], $_FILES['file'])) {

    $branch = $_POST['branch'];
    $semester = $_POST['semester'];
    $subject = $_POST['subject'];
    $title = $_POST['title'];
    $file = $_FILES['file'];

    // File details
    $filename = $file['name'];
    $tmp_name = $file['tmp_name'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($filename);

    // Move uploaded file
    if(move_uploaded_file($tmp_name, $target_file)){

        // Insert into database
        $upload_date = date("Y-m-d H:i:s");
        $insert = mysqli_query($conn, "INSERT INTO notes (branch, semester, subject, title, filename, upload_date) 
            VALUES ('$branch','$semester','$subject','$title','$filename','$upload_date')");

        if($insert){
            // File uploaded and database updated successfully
            echo "<p style='color:green; font-weight:bold;'>File uploaded successfully!</p>";
        } else {
            echo "<p style='color:red; font-weight:bold;'>Database error: Could not save the note.</p>";
        }

    } else {
        echo "<p style='color:red; font-weight:bold;'>Error: Could not upload file.</p>";
    }

} else {
    echo "<p style='color:red; font-weight:bold;'>Please fill all fields and select a file!</p>";
}
?>