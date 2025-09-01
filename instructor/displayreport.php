<?php
include_once ("../classes/instructor.php");
include_once ('includes/helperfunctions.php');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    $_SESSION["loggedIn"] = true;
    $email = $_SESSION["email"];
    $pass = $_SESSION["pass"];
    $currInst = new Instructor();
    $result = $currInst->fillFromSql($email, $pass);
} else {
    header("Location: ../student/studentindex.php");
}
?>

<?php
include ('includes/header.php');
?>
<script src="./includes/displayfunctions.js"></script>
<div id="login">
    <?php
    if ($result != -1) {
        //If instructor found, default prompt to display students in their sections
        include ('includes/sectionreportform.php');
    } else {
        $_SESSION["badLogin"] = true;
        header("Location: ./instructorindex.php");
    }
    ?>
</div>
<br>
<div id="resonse">
    <?php
    $sectInfo = $currInst->getSectionReport($_POST["classes"]);
    if (count($sectInfo) > 0) {
        echo "<input type='text' id='input' onkeyup='filter()' placeholder='Type to filter by name'>";
        echo "<table id=\"reportTable\">";
        echo "<tr>";
        echo "<th><button id=\"tableButton\" value=\"0\" onclick=\"sortTable(this.value,0)\" >Student</button></th>";
        echo "<th><button id=\"tableButton\" value=\"1\" onclick=\"sortTable(this.value,0)\" >ID Number</button></th>";
        echo "<th><button id=\"tableButton\" value=\"time\" onclick=\"sortTable(this.value,0)\">Time</button></th>";
        echo "</tr>";
        for ($i = 0; $i < count($sectInfo); $i++) {
            echo "<tr>";
            echo "<td>".$sectInfo[$i]["first_name"]." ".$sectInfo[$i]["last_name"]."</td>";
            echo "<td>".$sectInfo[$i]["id_student"]."</td>";
            $time = $sectInfo[$i]["time"];
        echo "<td value=\".$time\"].>".formatedTime($time)."</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    ?>
</div>

<?php
include ('includes/footer.html');
?>
