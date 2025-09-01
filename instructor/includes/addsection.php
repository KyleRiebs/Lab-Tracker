<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    include_once ("../../classes/section.php");
} else {
    header("Location: ../student/studentindex.php");
}



//Connect to database
require ('../../dbconnect.php');

$query = "SELECT * FROM `entity_course` WHERE `section_number` = :sn";

$statement = $pdo->prepare($query);
$statement->bindParam(":sn", $_POST["sectnum"]);
$statement->execute();

//Load data for instructor from sql into array
$results = $statement->fetchAll(PDO::FETCH_ASSOC);

//If there is an instructor with that email, cancel and save error
if (count($results) != 0) {
    $_SESSION["createErr"] = "Section with that section number already exist!";
    header("Location: ../../instructor/allsections.php");
} else {

//If not, create section
$newSect = new Section();

$newSect->disc = $_POST["disc"];
$newSect->courseNum = $_POST["cnum"];
$newSect->courseLetter = ucfirst($_POST["clet"]);
$newSect->sectionNum = $_POST["sectnum"];
$newSect->name = ucwords($_POST["name"]);

$newSect->addToSql();

header("Location: ../../instructor/allsections.php");
}


