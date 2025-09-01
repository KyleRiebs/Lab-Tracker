<?php
include_once ("../classes/student.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start(); //Start session
    $stuID = $_SESSION["stuID"]; //Get id from session
    $newSect = $_POST["sectNum"]; //Get new section #
    $currStu = new Student(); //Create student object
    $result = $currStu->fillFromSql($stuID); //Attempt to fill stu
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
    
    if ($result != -1){
        $result = $currStu->addSection($newSect);
        
        if ($result == -1) echo "Student is already in that section.";
        else if ($result == -2) echo "There is no section with that section number.";
        else echo "Section has been added to student account.";
        
    }else echo "ERROR LOADING STUDENT";
    
    ?>
</div>

<?php
include ('includes/footer.html');
?>
