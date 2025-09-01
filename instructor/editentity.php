<?php

include_once ("../classes/section.php");
include_once ("../classes/student.php");
include_once ("../classes/instructor.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    $_SESSION["loggedIn"] = true;
    $email = $_SESSION["email"];
    $pass = $_SESSION["pass"];
    $currInst = new Instructor();
    $result = $currInst->fillFromSql($email, $pass);
} else {
    header("Location: ./instructorhandler.php");
}
?>

<?php

include ('includes/header.php');
?>

<?php

$id = $_POST["id"];

if ($id < 10000) {
    //Instructor Edit
    include ('includes/editinstform.php');
} else if ($id < 100000) {
    //Section Edit
    include ('includes/editsectform.php');
} else {
    //Student Edit
    include ('includes/editstuform.php');
}
?>