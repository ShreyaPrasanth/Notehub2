<?php
include("config/db.php");

if(isset($_POST['branch'])){
    $branch = $_POST['branch'];
    $query = "SELECT DISTINCT semester FROM notes WHERE branch='$branch' ORDER BY semester ASC";
    $result = mysqli_query($conn, $query);

    echo '<option value="">Select Semester</option>';
    while($row = mysqli_fetch_assoc($result)){
        echo '<option value="'.$row['semester'].'">'.$row['semester'].'</option>';
    }
}
?>