<?php

include_once ("../classes/section.php");
include_once ("../classes/student.php");
include_once ("../classes/instructor.php");

$id = $_POST["id"];

if ($id < 10000) {
    //Instructor Edit
    $currInst = new Instructor();
    $currInst->fillFromSql($_POST["e"], $_POST["p"]);
    
    $currInst->setEmail($_POST["email"]);
    $currInst->setPass($_POST["pass"]);
    $currInst->setfName(ucfirst($_POST["fname"]));
    $currInst->setlName(ucfirst($_POST["lname"]));
    $currInst->setAdmin($_POST["admin"]);
    $currInst->setMI(ucfirst($_POST["mi"]));
    
    $sectsToDel = [];
    $j = 0;
    for ($i = 0; $i < count($currInst->getSections()); $i++) {
        if ($_POST[$i] != null){
            $sectsToDel[$j] = $_POST[$i];
            $j++;
        }
    }
    
    $currInst->updateSql($sectsToDel);
    header("Location: ./allinstructors.php");
    
} else if ($id < 100000) {
    //Section Edit
    $currSect = new Section();
    $currSect->fillFromSql($_POST["id"]);
    
    $currSect->sectionNum = $_POST["snum"];
    $currSect->disc = $_POST["disc"];
    $currSect->courseNum = $_POST["cnum"];
    $currSect->courseLetter = ucfirst($_POST["clet"]);
    $currSect->name = ucwords($_POST["name"]);
    
    $currSect->updateSql();
    
    header("Location: ./allsections.php");
    
} else {
    //Student Edit
    $currStu = new Student();
    $currStu->fillFromSql($id);
    
    $currStu->setfName(ucfirst($_POST["fname"]));
    $currStu->setlName(ucfirst($_POST["lname"]));
    $sectsToDel = [];
    $j = 0;
    for ($i = 0; $i < count($currStu->getSections()); $i++) {
        if ($_POST[$i] != null){
            $sectsToDel[$j] = $_POST[$i];
            $j++;
        }
    }
    
    $currStu->updateSql($sectsToDel);
    header("Location: ./allstudents.php");
}
?>

