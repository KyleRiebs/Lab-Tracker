<?php
include_once ("../classes/instructor.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {session_start();
    $_SESSION["loggedIn"] = true;
    $email = $_SESSION["email"];
    $pass = $_SESSION["pass"];
    $currInst = new Instructor();
    $result = $currInst->fillFromSql($email, $pass);
}else{
        header("Location: ../instructorhandler.php");
    }
?>

<?php
include ('./includes/header.php');
?>

<form action="./addinstsection.php" method="post">
    <div id=login> 
        <label for="sectNum">Section Number:</label>
        <input type="text" name="sectNum" pattern="[0-9]{5}" title="5 Digit Section Number" required>
        <br> <br>
        <button type="submit">Add Section</button>
    </div>
</form>

<?php
include ('includes/footer.html');
?>