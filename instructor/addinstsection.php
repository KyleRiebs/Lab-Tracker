<?php

include_once ("../classes/instructor.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    $_SESSION["loggedIn"] = true;
    $email = $_SESSION["email"];
    $pass = $_SESSION["pass"];
    $currInst = new Instructor();
    $result = $currInst->fillFromSql($email, $pass);
} else {
    header("Location: ../instructorhandler.php");
}

if ($result != -1) {
    $result = $currInst->addSection($_POST["sectNum"]);
    if ($result == -1) {
        $_SESSION["addError"] = "Instuctor is already assigned to this section!";
        header("Location: ./instructorhandler.php");
    } else if ($result == -2) {
        $_SESSION["addError"] = "There is no section with that section number";
        header("Location: ./instructorhandler.php");
    }else {
        header("Location: ./instructorhandler.php");
    }
}
    
    