<?php
include_once ("../classes/student.php");
// Connect to sql and try to find student and save into $currStu
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start(); //Start session
    $stuID = $_POST["studentID"]; //Get ID from form
    $_SESSION["stuID"] = $stuID; //Save student ID in session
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
    //If student is found and not in the lab, Log in
    if ($result != -1 && !$currStu->getInLab()) {
        echo "Select the class you are visiting the lab for:</p>";
        echo "<form action=\"studentlogin.php\" method=\"post\">";

        $classes = $currStu->getSections();
        for ($i = 0; $i < count($classes); $i++) {
            echo "<input type = \"radio\" name=\"classes\" value=\"" . $classes[$i]->id . "\"\>" . $classes[$i]->fullName() . "<br>";
        }

        echo "<br>";
        echo "<button type=\"submit\">Submit</button> ";
        echo "<button type=\"submit\" formaction=\"addsectionform.php\">Add section</button>";
        echo "</form>";

    }else if($result != -1 && $currStu->getInLab()){ //If found and logged in, log out\
        $currStu->setInLab(false);
        $currStu->saveToSql();
        $currStu->print();
    }
    else{
        echo "No student loaded with that ID!";
    }
    ?>

</div>



<?php
include ('includes/footer.html');
?>
