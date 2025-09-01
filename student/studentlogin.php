<?php
include_once "../classes/student.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start(); //Start session
    $choice = $_POST["classes"]; //Get ID from form
    $currStu = new Student(); //Create student object
    $result = $currStu->fillFromSql($_SESSION["stuID"]); //Attempt to fill stu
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
//Update student variables
    $currStu->setCurrClass($choice);
    $currStu->setSessionStart(time());
    $currStu->setInLab(true);

//Save changes
    $currStu->saveToSql();

    echo "Login Successful!"
    ?>
</div>

<?php
include ('includes/footer.html');
?>
