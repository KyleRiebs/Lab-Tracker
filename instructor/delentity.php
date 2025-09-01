<?php

include_once ("../classes/section.php");
include_once ("../classes/student.php");
include_once ("../classes/instructor.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    $_SESSION["loggedIn"] = true;
} else {
    header("Location: ./instructorhandler.php");
}

$id = $_POST["id"];

if ($id < 10000) {
    //Instructor delete
    $inst = new Instructor();
    $inst->fillFromSql($_POST["e"], $_POST["p"]);
    $inst->delFromSql();

    header("Location: ./allinstructors.php");
} else if ($id < 100000) {
    //Section Delete
    $sect = new Section();
    $sect->fillFromSql($id);
    $sect->delFromSql();
    header("Location: ./allsections.php");
} else {
    //Student delete
    $stu = new Student();
    $stu->fillFromSql($id);
    $stu->delFromSql();

    header("Location: ./allstudents.php");
}