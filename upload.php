<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Notes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script>
function updateSubjects(){
    var semester=document.getElementById("semester").value;
    var subject=document.getElementById("subject");
    subject.innerHTML="";
    var subjects=[];

    if(semester=="1"){ subjects=["Communication Skills in English","Mathematics I","Applied Physics I","Applied Chemistry","Engineering Graphics"]; }
    if(semester=="2"){ subjects=["Mathematics II","Applied Physics II","Environmental Science","Fundamentals of Electrical and Electronics Engineering","Problem Solving and Programming"]; }
    if(semester=="3"){ subjects=["Computer Organisation","Programming in C","Database Management Systems","Digital Computer Fundamentals"]; }
    if(semester=="4"){ subjects=["Object Oriented Programming","Computer Communication and Networks","Data Structures"]; }
    if(semester=="5"){ subjects=["Project Management and Software Engineering","Embedded System and Real Time Operating System","Operating System","Ethical Hacking"]; }
    if(semester=="6"){ subjects=["Entrepreneurship and Startup","Internet of Things","Server Administration","Software Testing"]; }

    subjects.forEach(function(sub){
        var option=document.createElement("option");
        option.value=sub;
        option.text=sub;
        subject.appendChild(option);
    });
}
</script>
</head>
<body>
<div class="container mt-5">
<h3>Upload Notes</h3>
<form action="save_notes.php" method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Branch</label>
<select name="branch" class="form-control">
<option>Computer Engineering</option>
<option>Mechanical Engineering</option>
<option>Electronics Engineering</option>
<option>Civil Engineering</option>
<option>Electrical and Electronics Engineering</option>
</select>
</div>

<div class="mb-3">
<label>Semester</label>
<select name="semester" id="semester" class="form-control" onchange="updateSubjects()">
<option value="">Select Semester</option>
<option value="1">Semester 1</option>
<option value="2">Semester 2</option>
<option value="3">Semester 3</option>
<option value="4">Semester 4</option>
<option value="5">Semester 5</option>
<option value="6">Semester 6</option>
</select>
</div>

<div class="mb-3">
<label>Subject</label>
<select name="subject" id="subject" class="form-control"><option>Select Subject</option></select>
</div>

<div class="mb-3">
<label>Upload PDF</label>
<input type="file" name="file" class="form-control" required>
</div>

<button class="btn btn-primary">Upload</button>
</form>
</div>
</body>
</html>