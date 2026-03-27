<?php
// ✅ Start session and get user ID
session_start();
$user_id = $_SESSION['user_id'] ?? 1; // default to 1 for testing if no login

// ✅ Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "config.php";

$message = '';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    // Handle file upload
    $branch = $_POST['branch'];
    $semester = $_POST['semester'];
    $subject = $_POST['subject'];
    $title = $_POST['title'];
    $file = $_FILES['file'];

    $filename = $file['name'];
    $tmp_name = $file['tmp_name'];

    // ✅ Uploads folder path fix
    $target_dir = __DIR__ . "/uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $target_file = $target_dir . basename($filename);

    if($filename == ''){
        $message = "<div class='alert alert-danger'>Please select a file!</div>";
    } elseif(move_uploaded_file($tmp_name, $target_file)){
        $upload_date = date("Y-m-d H:i:s");

        // ✅ Include user_id in INSERT to satisfy foreign key
        $insert = mysqli_query($conn, "INSERT INTO notes (branch, semester, subject, title, filename, upload_date, user_id) 
            VALUES ('$branch','$semester','$subject','$title','$filename','$upload_date','$user_id')");

        if($insert){
            $message = "<div class='alert alert-success'>File uploaded successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Database error: Could not save the note.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Error: Could not upload file.</div>";
    }
}

// Subjects per semester for Computer Engineering (add other branches if needed)
$subjects_by_sem = [
    "1"=>["Communication Skills in English","Mathematics 1","Applied Physics 1","Applied Chemistry","Engineering Graphics","Sports and Yoga"],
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
    <title>Upload Notes | NoteHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        const subjects_by_sem = <?php echo json_encode($subjects_by_sem); ?>;

        function updateSubjects() {
            const branch = document.getElementById("branch").value;
            const semester = document.getElementById("semester").value;
            const subjectSelect = document.getElementById("subject");

            // Clear previous options
            subjectSelect.innerHTML = '<option value="">Select Subject</option>';

            // Only populate if Computer Engineering is selected
            if(branch === "Computer Engineering" && subjects_by_sem[semester]){
                subjects_by_sem[semester].forEach(function(sub){
                    const option = document.createElement("option");
                    option.value = sub;
                    option.text = sub;
                    subjectSelect.appendChild(option);
                });
            }
        }
    </script>
</head>
<body>
<div class="container mt-5">
    <h3>Upload Notes</h3>

    <!-- Success/Error message -->
    <?php if(!empty($message)) echo $message; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Branch</label>
            <select name="branch" id="branch" class="form-control" onchange="updateSubjects()" required>
                <option value="">Select Branch</option>
                <option value="Computer Engineering">Computer Engineering</option>
                <option value="Mechanical Engineering">Mechanical Engineering</option>
                <option value="Electronics Engineering">Electronics Engineering</option>
                <option value="Civil Engineering">Civil Engineering</option>
                <option value="Electrical and Electronics Engineering">Electrical and Electronics Engineering</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Semester</label>
            <select name="semester" id="semester" class="form-control" onchange="updateSubjects()" required>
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
            <select name="subject" id="subject" class="form-control" required>
                <option value="">Select Subject</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" placeholder="Enter note title" required>
        </div>

        <div class="mb-3">
            <label>Upload File (PDF)</label>
            <input type="file" name="file" class="form-control" accept=".pdf" required>
        </div>

        <button type="submit" class="btn btn-primary">Upload</button>
    </form>
</div>
</body>
</html>