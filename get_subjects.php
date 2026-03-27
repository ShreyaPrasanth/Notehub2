<?php
// get_subjects.php
if(isset($_POST['branch']) && isset($_POST['semester'])){
    $branch = $_POST['branch'];
    $semester = $_POST['semester'];

    // Subjects for each branch + semester
    $subjects = [
        "Computer Engineering" => [
            "1" => [
                "Communication skills in English",
                "Mathematics 1",
                "Applied physics 1",
                "Applied chemistry",
                "Engineering Graphics",
                "Applied physics lab",
                "Applied chemistry lab",
                "Introduction to IoT systems lab",
                "Engineering workshop practice",
                "Sports and yoga"
            ],
            // You can add semesters 2-6 later
        ],
        // Other branches can be added later if needed
    ];

    $options = "<option value=''>Select Subject</option>";

    if(isset($subjects[$branch][$semester])){
        foreach($subjects[$branch][$semester] as $sub){
            $options .= "<option value='$sub'>$sub</option>";
        }
    }

    echo $options;
}
?>