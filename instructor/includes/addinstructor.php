<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    include_once ("../../classes/instructor.php");
    $email = $_POST["email"];
    $pass = $_POST["pass"];
    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $mi = $_POST["mi"];
    $admin = $_POST["admin"];
} else {
    header("Location: ../student/studentindex.php");
}

$tempE = explode("@", $email);
if ($tempE[1] != "rcc.edu") {
    $_SESSION["createErr"] = "Must use an rcc.edu email to register!";
    header("Location: ../../instructor/allinstructors.php");
} else {

//Connect to database
    require ('../../dbconnect.php');

    $query = "SELECT * FROM `entity_instructor` WHERE `email` = :e";

    $statement = $pdo->prepare($query);
    $statement->bindParam(":e", $email);
    $statement->execute();

//Load data for instructor from sql into array
    $results = $statement->fetchAll(PDO::FETCH_ASSOC);

//If there is an instructor with that email, cancel and save error
    if (count($results) != 0) {
        $_SESSION["createErr"] = "Email already linked with another instructor!";
        header("Location: ../../instructor/allinstructors.php");
    } else {

//If not, create instructor
        $newInst = new Instructor();

        $newInst->setEmail($email);
        $newInst->setPass($pass);
        $newInst->setMI(ucfirst($mi));
        $newInst->setfName(ucfirst($fname));
        $newInst->setlName(ucfirst($lname));
        $newInst->setAdmin($admin);

        $newInst->addToSql();

        header("Location: ../../instructor/allinstructors.php");
    }
}

