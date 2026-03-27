
<?php
include "config.php";

// Get filters
$branch = isset($_GET['branch']) ? $_GET['branch'] : '';
$semester = isset($_GET['semester']) ? $_GET['semester'] : '';
$subject = isset($_GET['subject']) ? $_GET['subject'] : '';

// Fetch data only if filters selected
$questions = [];
if($branch != '' && $semester != '' && $subject != ''){
    $sql = "SELECT * FROM previous_questions 
            WHERE branch='$branch' AND semester='$semester' AND subject='$subject'
            ORDER BY upload_date DESC";
    $questions = mysqli_query($conn, $sql);
}

// FULL SUBJECT LIST (FIXED)
$subjects_by_sem = [
    "Computer Engineering"=>[
        "1"=>["Communication Skills in English","Mathematics 1","Applied Physics 1","Applied Chemistry","Engineering Graphics"],
        "2"=>["Mathematics 2","Applied Physics 2","Environmental Science","Fundamentals of Electrical and Electronics Engineering","Problem Solving and Programming"],
        "3"=>["Computer Organisation","Programming in C","Database Management Systems","Digital Computer Fundamentals"],
        "4"=>["Object Oriented Programming","Computer Communication and Networks","Data Structures"],
        "5"=>["Project Management and Software Engineering","Embedded System and Real Time Operating System","Operating System","Ethical Hacking"],
        "6"=>["Entrepreneurship and Startup","Internet of Things","Server Administration","Software Testing"]
    ],
    "Mechanical Engineering"=>[
        "1"=>["Mathematics 1","Applied Physics 1","Applied Chemistry","Engineering Graphics","Engineering Mechanics"],
        "2"=>["Mathematics 2","Applied Physics 2","Workshop Practice","Thermodynamics","Materials Science"],
        "3"=>["Fluid Mechanics","Strength of Materials","Manufacturing Technology","Machine Drawing"],
        "4"=>["Heat Transfer","Dynamics of Machines","Machine Design","CAD/CAM"],
        "5"=>["Control Systems","Industrial Engineering","Automobile Engineering","Robotics"],
        "6"=>["Project Management","Renewable Energy","Mechatronics","Entrepreneurship"]
    ],
    "Electronics Engineering"=>[
        "1"=>["Mathematics 1","Applied Physics 1","Applied Chemistry","Basic Electronics","Engineering Graphics"],
        "2"=>["Mathematics 2","Circuit Theory","Digital Electronics","Electrical Machines","Computer Programming"],
        "3"=>["Microprocessors","Analog Electronics","Communication Systems","Signals and Systems"],
        "4"=>["Control Systems","Embedded Systems","Power Electronics","Data Structures"],
        "5"=>["VLSI Design","Networking","Instrumentation","Project Management"],
        "6"=>["IoT","Industrial Automation","Software Testing","Entrepreneurship"]
    ],
    "Civil Engineering"=>[
        "1"=>["Mathematics 1","Applied Physics 1","Applied Chemistry","Engineering Graphics","Basic Mechanics"],
        "2"=>["Mathematics 2","Surveying","Building Materials","Applied Mechanics","Environmental Science"],
        "3"=>["Structural Analysis","Fluid Mechanics","Construction Technology","Geotechnical Engineering"],
        "4"=>["Transportation Engineering","Hydraulics","Concrete Technology","Design of Steel Structures"],
        "5"=>["Irrigation Engineering","Estimation and Costing","Project Management","Urban Planning"],
        "6"=>["Bridge Engineering","Construction Management","Entrepreneurship","Environmental Engineering"]
    ],
    "Electrical and Electronics Engineering"=>[
        "1"=>["Mathematics 1","Applied Physics 1","Applied Chemistry","Basic Electrical Engineering","Engineering Graphics"],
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
<title>View Question Papers</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<script>
function filterSubjects(){
    var branch = document.getElementById("branch").value;
    var semester = document.getElementById("semester").value;
    var subjectSelect = document.getElementById("subject");

    subjectSelect.innerHTML = '<option value="">Select Subject</option>';

    var subjects = <?php echo json_encode($subjects_by_sem); ?>;

    if(subjects[branch] && subjects[branch][semester]){
        subjects[branch][semester].forEach(function(sub){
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

    window.location.href = "view_questions.php?branch="+branch+"&semester="+semester+"&subject="+subject;
}
</script>

</head>

<body>

<div class="container mt-5">

<h3>View Previous Question Papers</h3>

<div class="row mb-4">
    <div class="col-md-3">
        <label>Branch</label>
        <select id="branch" class="form-control">
            <option value="">Select Branch</option>
            <?php foreach($subjects_by_sem as $b => $s){ ?>
                <option value="<?php echo $b; ?>" <?php if($branch==$b) echo "selected";?>><?php echo $b; ?></option>
            <?php } ?>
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
            if($branch && $semester && isset($subjects_by_sem[$branch][$semester])){
                foreach($subjects_by_sem[$branch][$semester] as $sub){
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

<?php if(!empty($questions) && mysqli_num_rows($questions) > 0){ ?>

<table class="table table-bordered table-striped text-center">

<thead class="table-dark">
<tr>
<th>Branch</th>
<th>Semester</th>
<th>Subject</th>
<th>Year</th>
<th>Question</th>
<th>Answer</th>
<th>Date</th>
</tr>
</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($questions)){ ?>

<tr>
<td><?php echo $row['branch']; ?></td>
<td><?php echo $row['semester']; ?></td>
<td><?php echo $row['subject']; ?></td>
<td><?php echo $row['year']; ?></td>

<td>
<a href="uploads_questions/<?php echo $row['filename_question']; ?>" target="_blank" class="btn btn-info btn-sm">Preview</a>
<a href="uploads_questions/<?php echo $row['filename_question']; ?>" download class="btn btn-primary btn-sm">Download</a>
<a href="delete.php?id=<?php echo $row['id']; ?>&type=question"
   class="btn btn-danger btn-sm"
   onclick="return confirm('Are you sure you want to delete this question?');">
   Delete
</a>
</td>

<td>
<a href="uploads_questions/<?php echo $row['filename_answer']; ?>" target="_blank" class="btn btn-info btn-sm">Preview</a>
<a href="uploads_questions/<?php echo $row['filename_answer']; ?>" download class="btn btn-success btn-sm">Download</a>
</td>

<td><?php echo $row['upload_date']; ?></td>

</tr>

<?php } ?>

</tbody>
</table>

<?php } elseif($branch != "" || $semester != "" || $subject != "") { ?>

<p class="text-danger">No question papers found for selected filters.</p>

<?php } ?>

</div>

</body>
</html>
