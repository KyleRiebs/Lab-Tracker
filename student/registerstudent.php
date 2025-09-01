<?php
include_once ("../classes/student.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start(); //Start session
    $stuID = $_POST["studentID"]; //Get info from form
    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $currStu = new Student(); //Create student object
    $result = $currStu->fillFromSql($stuID); //Attempt to fill stu to see if already exists
} else {
    header("Location: ./studentindex.php");
}
?>

<?php
include ('includes/header.html');
include ('includes/loginform.html');
?>

<div id="response">
    <?php
    if ($result == -1) {
        $currStu->setID($stuID);
        $currStu->setfName($fname);
        $currStu->setlName($lname);
        $currStu->addToSql();
        echo "Student Added!";
        
    } else {
        echo "Student with ID " . $currStu->getID() . " already exists.";
    }
    ?>
</div>

<?php
include ('includes/footer.html');
?>

