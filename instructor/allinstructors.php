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
        echo '<form method="post" action="./includes/addinstructor.php">';
        echo '<label for="email">Email:</label>';
        echo '<input type="email" name="email" maxlength="50" required>';
        echo '<br>';
        echo '<label for="pass">Password:</label>';
        echo '<input type="text" name="pass" maxlength="30" required>';
        echo '<br>';
        echo '<label for="fname">First Name:</label>';
        echo '<input type="text" name="fname" maxlength="20" required>';
        echo '<br>';
        echo '<label for="lname">Last Name:</label>';
        echo '<input type="text" name="lname" maxlength="30" required>';
        echo '<br>';
        echo '<label for="mi">Middle Initial:</label>';
        echo '<input type="text" name="mi" maxlength="1" pattern="[A-Za-z]{1}" required>';
        echo '<br>';
        echo '<label for="admin">Admin:</label>';
        echo 'Yes<input type="radio" name="admin" value="1">';
        echo 'No<input type="radio" name="admin" value="0" checked>';
        echo '<br> <br>';
        echo '<input type="submit" value="Create Instructor Account">';
        echo '</form>';
        
        //Then print error message if you ran into an error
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
    $instuctors = getAllInst();
    if (count($instuctors) > 0) {
        echo "<input type='text' id='input' onkeyup='filter()' placeholder='Type to filter by name'>";
        echo "<table id='reportTable'>";
        echo "<tr>";
        echo "<th><button id='tableButton' value='0' onclick='sortTable(this.value,0)' >Instructor</button></th>";
        echo "<th><button id='tableButton' value='1' onclick='sortTable(this.value,1)' >Admin</button></th>";
        echo "<th><button id='tableButton' value='2' onclick='sortTable(this.value,0)' >Email</button></th>";
        echo "<th><button id='tableButton' value='3' onclick='sortTable(this.value,0)' >Password</button></th>";
        echo "<th>Edit</th>";
        echo "<th>Delete</th>";
        echo "</tr>";
        for ($i = 0; $i < count($instuctors); $i++) {
            echo "<tr>";
            echo "<td>" . $instuctors[$i]->getfName() . " " . $instuctors[$i]->getMI() . ". " . $instuctors[$i]->getlName() . "</td>";
            $a = ($instuctors[$i]->getAdmin()) ? "Yes" : "No";
            echo "<td>" . $a . "</td>";
            echo "<td>" . $instuctors[$i]->getEmail() . "</td>";
            echo "<td>" . $instuctors[$i]->getPass() . "</td>";
            //Edit Button
            echo "<td>";
            echo "<form action='editentity.php' method='post'>";
            echo "<input type='hidden' id='id' name='id' value='" . $instuctors[$i]->getID() . "'>";
            echo "<input type='hidden' id='e' name='e' value='". $instuctors[$i]->getEmail() ."'>";
            echo "<input type='hidden' id='p' name='p' value='". $instuctors[$i]->getPass() ."'>";
            echo "<input type='submit' value='Edit'>";
            echo "</form></td>";
            //Delete Button
            echo "<td>";
            echo "<form action='delentity.php' method='post'>";
            echo "<input type='hidden' id='id' name='id' value='" . $instuctors[$i]->getID() . "'>";
            echo "<input type='hidden' id='e' name='e' value='". $instuctors[$i]->getEmail() ."'>";
            echo "<input type='hidden' id='p' name='p' value='". $instuctors[$i]->getPass() ."'>";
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