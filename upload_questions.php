<?php
include "config.php";

session_start();

if(!isset($_SESSION['user_id'])){
    die("Error: User not logged in");
}

$user_id = $_SESSION['user_id'];



$message = '';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $branch = $_POST['branch'];
    $semester = $_POST['semester'];
    $subject = $_POST['subject'];
    $year = $_POST['year'];

    $questionFile = $_FILES['question_file'];
    $answerFile = $_FILES['answer_file'];

    $q_filename = $questionFile['name'];
    $q_tmp = $questionFile['tmp_name'];
    $a_filename = $answerFile['name'];
    $a_tmp = $answerFile['tmp_name'];

    $target_dir = "uploads_questions/";
    $q_target = $target_dir . basename($q_filename);
    $a_target = $target_dir . basename($a_filename);

    if($q_filename == '' || $a_filename == ''){
        $message = "<div class='alert alert-danger'>Please select both files!</div>";
    } elseif(move_uploaded_file($q_tmp, $q_target) && move_uploaded_file($a_tmp, $a_target)){
        $upload_date = date("Y-m-d H:i:s");
        $insert = mysqli_query($conn, "INSERT INTO previous_questions 
(user_id, branch, semester, subject, year, filename_question, filename_answer, upload_date)
VALUES ('$user_id','$branch','$semester','$subject','$year','$q_filename','$a_filename','$upload_date')");
        if($insert){
            $message = "<div class='alert alert-success'>Files uploaded successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Database error: Could not save the files.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Error: Could not upload files.</div>";
    }
}

// Subjects per branch & semester
$subjects = [
    "Computer Engineering"=>[
        "1"=>["Communication Skills in English","Mathematics 1","Applied Physics 1","Applied Chemistry","Engineering Graphics","Sports and Yoga"],
        "2"=>["Mathematics 2","Applied Physics 2","Environmental Science","Fundamentals of Electrical and Electronics Engineering","Problem Solving and Programming"],
        "3"=>["Computer Organisation","Programming in C","Database Management Systems","Digital Computer Fundamentals"],
        "4"=>["Object Oriented Programming","Computer Communication and Networks","Data Structures"],
        "5"=>["Project Management and Software Engineering","Embedded System and Real Time Operating System","Operating System","Ethical Hacking"],
        "6"=>["Entrepreneurship and Startup","Internet of Things","Server Administration","Software Testing"]
    ],
    "Mechanical Engineering"=>[
        "1"=>["Mathematics 1","Applied Physics 1","Applied Chemistry","Engineering Graphics","Engineering Mechanics","Sports and Yoga"],
        "2"=>["Mathematics 2","Applied Physics 2","Workshop Practice","Thermodynamics","Materials Science"],
        "3"=>["Fluid Mechanics","Strength of Materials","Manufacturing Technology","Machine Drawing"],
        "4"=>["Heat Transfer","Dynamics of Machines","Machine Design","CAD/CAM"],
        "5"=>["Control Systems","Industrial Engineering","Automobile Engineering","Robotics"],
        "6"=>["Project Management","Renewable Energy","Mechatronics","Entrepreneurship"]
    ],
    "Electronics Engineering"=>[
        "1"=>["Mathematics 1","Applied Physics 1","Applied Chemistry","Basic Electronics","Engineering Graphics","Sports and Yoga"],
        "2"=>["Mathematics 2","Circuit Theory","Digital Electronics","Electrical Machines","Computer Programming"],
        "3"=>["Microprocessors","Analog Electronics","Communication Systems","Signals and Systems"],
        "4"=>["Control Systems","Embedded Systems","Power Electronics","Data Structures"],
        "5"=>["VLSI Design","Networking","Instrumentation","Project Management"],
        "6"=>["IoT","Industrial Automation","Software Testing","Entrepreneurship"]
    ],
    "Civil Engineering"=>[
        "1"=>["Mathematics 1","Applied Physics 1","Applied Chemistry","Engineering Graphics","Basic Mechanics","Sports and Yoga"],
        "2"=>["Mathematics 2","Surveying","Building Materials","Applied Mechanics","Environmental Science"],
        "3"=>["Structural Analysis","Fluid Mechanics","Construction Technology","Geotechnical Engineering"],
        "4"=>["Transportation Engineering","Hydraulics","Concrete Technology","Design of Steel Structures"],
        "5"=>["Irrigation Engineering","Estimation and Costing","Project Management","Urban Planning"],
        "6"=>["Bridge Engineering","Construction Management","Entrepreneurship","Environmental Engineering"]
    ],
    "Electrical and Electronics Engineering"=>[
        "1"=>["Mathematics 1","Applied Physics 1","Applied Chemistry","Basic Electrical Engineering","Engineering Graphics","Sports and Yoga"],
        "2"=>["Mathematics 2","Circuit Theory","Electromagnetics","Digital Electronics","Computer Programming"],
        "3"=>["Power Systems","Control Systems","Electrical Machines","Signals and Systems"],
        "4"=>["Power Electronics","Microprocessors","Renewable Energy","Data Structures"],
        "5"=>["Industrial Automation","Instrumentation","Embedded Systems","Project Management"],
        "6"=>["IoT","Smart Grid","Software Testing","Entrepreneurship"]
    ]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Question & Answer | NodeHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        const subjects = <?php echo json_encode($subjects); ?>;

        function updateSubjects() {
            const branch = document.getElementById("branch").value;
            const semester = document.getElementById("semester").value;
            const subjectSelect = document.getElementById("subject");
            subjectSelect.innerHTML = '<option value="">Select Subject</option>';
            if(subjects[branch] && subjects[branch][semester]){
                subjects[branch][semester].forEach(function(sub){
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
<h3>Upload Question Paper & Answer Key</h3>

<?php if(!empty($message)) echo $message; ?>

<form action="" method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <label>Branch</label>
        <select name="branch" id="branch" class="form-control" onchange="updateSubjects()" required>
            <option value="">Select Branch</option>
            <?php foreach($subjects as $b => $s){ ?>
                <option value="<?php echo $b; ?>"><?php echo $b; ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Semester</label>
        <select name="semester" id="semester" class="form-control" onchange="updateSubjects()" required>
            <option value="">Select Semester</option>
            <?php for($i=1;$i<=6;$i++){ ?>
                <option value="<?php echo $i; ?>">Semester <?php echo $i; ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Subject</label>
        <select name="subject" id="subject" class="form-control" required>
            <option value="">Select Subject</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Year</label>
        <select name="year" class="form-control" required>
            <option value="">Select Year</option>
            <?php for($y=2021;$y<=2026;$y++){ ?>
                <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Question Paper (PDF)</label>
        <input type="file" name="question_file" class="form-control" accept=".pdf" required>
    </div>

    <div class="mb-3">
        <label>Answer Key (PDF)</label>
        <input type="file" name="answer_file" class="form-control" accept=".pdf" required>
    </div>

    <button type="submit" class="btn btn-primary">Upload</button>
</form>
</div>
</body>
</html>