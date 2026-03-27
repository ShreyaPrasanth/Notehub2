
<?php
include "config.php";

// Get filter values from URL (GET)
$branch = isset($_GET['branch']) ? $_GET['branch'] : '';
$semester = isset($_GET['semester']) ? $_GET['semester'] : '';
$subject = isset($_GET['subject']) ? $_GET['subject'] : '';

// Only query notes if all filters are selected
$notes = [];
if($branch != '' && $semester != '' && $subject != ''){
    $sql = "SELECT * FROM notes WHERE branch='$branch' AND semester='$semester' AND subject='$subject' ORDER BY upload_date DESC";
    $notes = mysqli_query($conn, $sql);
}

// Subjects per semester (Computer Engineering example)
$subjects_by_sem = [
    "1"=>["Communication Skills in English","Mathematics 1","Applied Physics 1","Applied Chemistry","Engineering Graphics"],
    "2"=>["Mathematics 2","Applied Physics 2","Environmental Science","Fundamentals of Electrical and Electronics Engineering","Problem Solving and Programming"],
    "3"=>["Computer Organisation","Programming in C","Database Management Systems","Digital Computer Fundamentals"],
    "4"=>["Object Oriented Programming","Computer Communication and Networks","Data Structures"],
    "5"=>["Project Management and Software Engineering","Embedded System and Real Time Operating System","Operating System","Ethical Hacking"],
    "6"=>["Entrepreneurship and Startup","Internet of Things","Server Administration","Software Testing"]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Notes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script>
function filterSubjects(){
    var semester = document.getElementById("semester").value;
    var subjectSelect = document.getElementById("subject");
    subjectSelect.innerHTML = '<option value="">Select Subject</option>';
    var subjects_by_sem = <?php echo json_encode($subjects_by_sem); ?>;
    if(subjects_by_sem[semester]){
        subjects_by_sem[semester].forEach(function(sub){
            var opt = document.createElement("option");
            opt.value = sub;
            opt.text = sub;
            subjectSelect.appendChild(opt);
        });
    }
}
function submitFilter(){
    var branch = document.getElementById("branch").value;
    var semester = document.getElementById("semester").value;
    var subject = document.getElementById("subject").value;
    if(branch=="" || semester=="" || subject==""){
        alert("Please select branch, semester, and subject!");
        return false;
    }
    window.location.href = "view_notes.php?branch="+branch+"&semester="+semester+"&subject="+subject;
}
</script>
</head>
<body>
<div class="container mt-5">
<h3>View Notes</h3>

<div class="row mb-4">
    <div class="col-md-3">
        <label>Branch</label>
        <select id="branch" class="form-control">
            <option value="">Select Branch</option>
            <option value="Computer Engineering" <?php if($branch=="Computer Engineering") echo "selected";?>>Computer Engineering</option>
            <option value="Mechanical Engineering" <?php if($branch=="Mechanical Engineering") echo "selected";?>>Mechanical Engineering</option>
            <option value="Electronics Engineering" <?php if($branch=="Electronics Engineering") echo "selected";?>>Electronics Engineering</option>
            <option value="Civil Engineering" <?php if($branch=="Civil Engineering") echo "selected";?>>Civil Engineering</option>
            <option value="Electrical and Electronics Engineering" <?php if($branch=="Electrical and Electronics Engineering") echo "selected";?>>Electrical and Electronics Engineering</option>
        </select>
    </div>
    <div class="col-md-3">
        <label>Semester</label>
        <select id="semester" class="form-control" onchange="filterSubjects()">
            <option value="">Select Semester</option>
            <?php for($i=1;$i<=6;$i++){ ?>
            <option value="<?php echo $i; ?>" <?php if($semester==$i) echo "selected";?>>Semester <?php echo $i; ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="col-md-3">
        <label>Subject</label>
        <select id="subject" class="form-control">
            <option value="">Select Subject</option>
            <?php
            if($semester && isset($subjects_by_sem[$semester])){
                foreach($subjects_by_sem[$semester] as $sub){
                    $sel = ($subject==$sub) ? "selected" : "";
                    echo "<option value='$sub' $sel>$sub</option>";
                }
            }
            ?>
        </select>
    </div>
    <div class="col-md-3 mt-4">
        <button class="btn btn-primary mt-2" onclick="submitFilter()">Filter</button>
    </div>
</div>

<?php if(!empty($notes) && mysqli_num_rows($notes) > 0){ ?>
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>Branch</th>
<th>Semester</th>
<th>Subject</th>
<th>Title</th>
<th>Uploaded On</th>
<th>Preview</th>
<th>Download</th>
</tr>
</thead>
<tbody>
<?php while($row = mysqli_fetch_assoc($notes)){ ?>
<tr>
<td><?php echo $row['branch']; ?></td>
<td><?php echo $row['semester']; ?></td>
<td><?php echo $row['subject']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['upload_date']; ?></td>
<td>
    <a href="uploads/<?php echo $row['filename']; ?>" target="_blank" class="btn btn-info btn-sm">Preview</a>
</td>
<td>
    <a href="uploads/<?php echo $row['filename']; ?>" download class="btn btn-success btn-sm">Download</a>

    <a href="delete.php?id=<?php echo $row['id']; ?>&type=note"
       class="btn btn-danger btn-sm"
       onclick="return confirm('Are you sure you want to delete this note?');">
       Delete
    </a>
</td>
</tr>
<?php } ?>
</tbody>
</table>
<?php } elseif($branch != "" || $semester != "" || $subject != "") { ?>
    <p class="text-danger">No notes found for the selected branch, semester, and subject.</p>
<?php } ?>
</div>
</body>
</html>

