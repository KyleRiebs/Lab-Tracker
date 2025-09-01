<?php

include_once ("../classes/student.php");

function formatedTime($temp) {
    $seconds = $temp % 60;
    $temp /= 60;

    if ($temp < 1) {
        return $seconds . " seconds";
    }

    $minutes = $temp % 60;
    $temp /= 60;

    if ($temp < 1) {
        return $minutes . " minutes and " . $seconds . " seconds";
    }

    $hours = $temp % 60;

    return $hours . " hours " . $minutes . " minutes and " . $seconds . " seconds";
}

function getAllStu() {
    $stuArry = [];

    //Connect to database
    require ('../dbconnect.php');

    $query = "SELECT `id_student` FROM `lab_tracker`.`entity_student` AS `entity_student`";

    $statement = $pdo->prepare($query);
    $statement->execute();
    //Load data for students from sql into array
    $results = $statement->fetchAll(PDO::FETCH_ASSOC);

    for ($i = 0; $i < count($results); $i++) {
        $stuArry[$i] = new Student();
        $stuArry[$i]->fillFromSql($results[$i]["id_student"]);
    }

    return $stuArry;
}

function getAllInst() {
    $instArry = [];

    //Connect to database
    require ('../dbconnect.php');
    
    $query = "SELECT `email`, `password` FROM `lab_tracker`.`entity_instructor` AS `entity_instructor`";
    $statement = $pdo->prepare($query);
    $statement->execute();
    //Load data for instuctors from sql into array
    $results = $statement->fetchAll(PDO::FETCH_ASSOC);
    
    for ($i = 0; $i < count($results); $i++) {
        $instArry[$i] = new Instructor();
        $instArry[$i]->fillFromSql($results[$i]["email"],$results[$i]["password"]);
    }
    return $instArry;
}

function getAllSect(){
    $sectArry = [];
    
    //Connect to database
    require ('../dbconnect.php');
    
    $query = "SELECT `section_number` FROM `lab_tracker`.`entity_course` AS `entity_instructor`";
    $statement = $pdo->prepare($query);
    $statement->execute();
    //Load data for sections from sql into array
    $results = $statement->fetchAll(PDO::FETCH_ASSOC);
    
    for ($i = 0; $i < count($results); $i++) {
        $sectArry[$i] = new Section();
        $sectArry[$i]->fillFromSql($results[$i]["section_number"]);
    }
    return $sectArry;
}
