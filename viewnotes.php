<?php
include "config.php";
$result=mysqli_query($conn,"SELECT * FROM notes");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Notes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
<h3>Notes</h3>
<table class="table table-bordered">
<tr>
<th>Branch</th>
<th>Semester</th>
<th>Subject</th>
<th>Download</th>
<th>Delete</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['branch']; ?></td>
<td><?php echo $row['semester']; ?></td>
<td><?php echo $row['subject']; ?></td>
<td><a href="uploads/<?php echo $row['file']; ?>" class="btn btn-success">Download</a></td>
<td><a href="delete_note.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a></td>
</tr>
<?php } ?>

</table>
</div>
</body>
</html>