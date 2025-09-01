<?php
session_start();
include_once ("../classes/instructor.php");
include_once ("../classes/student.php");
include_once ('includes/helperfunctions.php');
if (!$_SESSION["loggedIn"]) {
    header("Location: ../student/studentindex.php");
} else {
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
    if ($result != -1 && $currInst->getAdmin()) {
        //If instructor found, start with form to add a new one
        echo '<form method="post" action="./includes/addsection.php">';
        echo '<label for="disc">Discipline:</label>';
        echo '<select name="disc">';
        echo '<option value"1">CIS</option>';
        echo '<option value"2">CSC</option>';
        echo '</select><br>';
        echo '<label for="cnum">Course Number:</label>';
        echo '<input type="text" name="cnum" maxlength="4" pattern="[0-9]{1-4}" title="1-4 Digit Course Number" required>';
        echo '<br>';
        echo '<label for="clet">Course Letter:</label>';
        echo '<input type="text" name="clet" maxlength="1" pattern="[A-Za-z]{1}" title="1 Letter">';
        echo '<br>';
        echo '<label for="sectnum">Section Number:</label>';
        echo '<input type="text" name="sectnum" maxlength="5" pattern="[0-9]{5}" title="5 Digit Section Number" required>';
        echo '<br>';
        echo '<label for="name">Name:</label>';
        echo '<input type="text" name="name" maxlength="50" required>';
        echo '<br> <br>';
        echo '<input type="submit" value="Create Section">';
        echo '</form>';
        
        //Then print error message if you tried to add an section that already exist
        if ($_SESSION["createErr"] != ""){
            echo '<br>';
            echo $_SESSION["createErr"];
            $_SESSION["createErr"] = "";
        }
    } else {
        $_SESSION["badLogin"] = true;
        header("Location: ./instructorindex.php");
    }
    ?>
</div>
<br>
<div id="resonse">
    <?php
    $sections = getAllSect();
    if (count($sections) > 0) {
        echo "<input type='text' id='input' onkeyup='filter()' placeholder='Type to filter by course number'>";
        echo "<table id='reportTable'>";
        echo "<tr>";
        echo "<th><button id='tableButton' value='0' onclick='sortTable(this.value,0)' >Course Number</button></th>";
        echo "<th><button id='tableButton' value='1' onclick='sortTable(this.value,0)' >Section Number</button></th>";
        echo "<th><button id='tableButton' value='2' onclick='sortTable(this.value,0)' >Description</button></th>";
        echo "<th>Edit</th>";
        echo "<th>Delete</th>";
        echo "</tr>";
        for ($i = 0; $i < count($sections); $i++) {
            echo "<tr>";
            echo "<td>" . $sections[$i]->disc . "-" . $sections[$i]->courseNum . $sections[$i]->courseLetter . "</td>";
            echo "<td>" . $sections[$i]->sectionNum . "</td>";
            echo "<td>" . $sections[$i]->name . "</td>";
            //Edit Button
            echo "<td>";
            echo "<form action='editentity.php' method='post'>";
            echo "<input type='hidden' id='id' name='id' value='" . $sections[$i]->sectionNum . "'>";
            echo "<input type='submit' value='Edit'>";
            echo "</form></td>";
            //Delete Button
            echo "<td>";
            echo "<form action='delentity.php' method='post'>";
            echo "<input type='hidden' id='id' name='id' value='" . $sections[$i]->sectionNum . "'>";
            echo "<input type='submit' value='Delete'>";
            echo "</form></td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    ?>
</div>
