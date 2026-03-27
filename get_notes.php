<?php
include("config/db.php");

if(isset($_POST['branch'], $_POST['semester'], $_POST['subject'])){
    $branch = $_POST['branch'];
    $semester = $_POST['semester'];
    $subject = $_POST['subject'];

    $query = "SELECT * FROM notes WHERE branch='$branch' AND semester='$semester' AND subject='$subject'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){
        echo '<table>
                <tr>
                    <th>Title</th>
                    <th>Download</th>
                </tr>';
        while($row = mysqli_fetch_assoc($result)){
            echo '<tr>
                    <td>'.htmlspecialchars($row['title']).'</td>
                    <td><a class="download" href="uploads/'.urlencode($row['filename']).'" download>Download</a></td>
                  </tr>';
        }
        echo '</table>';
    } else {
        echo 'No notes found.';
    }
}
?>