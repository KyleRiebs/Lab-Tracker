<?php
session_start();
include_once ("../classes/instructor.php");
include_once ("../classes/student.php");
include_once ('includes/helperfunctions.php');
if (!$_SESSION["loggedIn"]) {
    header("Location: ../student/studentindex.php");
}else{
    $email = $_SESSION["email"];
    $pass = $_SESSION["pass"];
}
$currInst = new Instructor();
$result = $currInst->fillFromSql($email, $pass);
?>

<?php
include ('includes/header.php');
?>
<script src="./includes/displayfunctions.js"></script>

<div id="login">
    <?php
    if ($result == -1) {
        $_SESSION["badLogin"] = true;
        header("Location: ./instructorindex.php");
    }
    ?>
</div>
<br>
<div id="resonse">
    <?php
    $students = getAllStu();
    if (count($students) > 0) {
        echo "<input type='text' id='input' onkeyup='filter()' placeholder='Type to filter by name'>";
        echo "<table id='reportTable'>";
        echo "<tr>";
        echo "<th><button id='tableButton' value='0' onclick='sortTable(this.value,0)' >Student</button></th>";
        echo "<th><button id='tableButton' value='1' onclick='sortTable(this.value,0)' >ID Number</button></th>";
        echo "<th>Edit</th>";
        echo "<th>Delete</th>";
        echo "</tr>";
        for ($i = 0; $i < count($students); $i++) {
            echo "<tr>";
            echo "<td>".$students[$i]->getfName()." ".$students[$i]->getlName()."</td>";
            echo "<td>".$students[$i]->getID()."</td>";
            
            //Edit Button
            echo "<td>";
            echo "<form action='editentity.php' method='post'>";
            echo "<input type='hidden' id='id' name='id' value='". $students[$i]->getID() ."'>";
            echo "<input type='submit' value='Edit'>";
            echo "</form></td>";
            //Delete Button
            echo "<td>";
            echo "<form action='delentity.php' method='post'>";
            echo "<input type='hidden' id='id' name='id' value='". $students[$i]->getID() ."'>";
            echo "<input type='submit' value='Delete'>";
            echo "</form></td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    ?>
</div>

<?php
include ('includes/footer.html');
?>