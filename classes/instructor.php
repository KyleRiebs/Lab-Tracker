<?php

/**
 * Description of instructor
 *
 * @author Kyle
 */
include_once ("section.php");

class Instructor {

    private $id;
    private $email;
    private $password;
    private $admin;
    private $fname;
    private $lname;
    private $mi;
    private $sections = [];

    public function getID() {
        return $this->id;
    }

    public function setID($id) {
        $this->id = $id;
    }

    public function getEmail() {
        return $this->email;
    }

    public function setEmail($e) {
        $this->email = $e;
    }

    public function getPass() {
        return $this->password;
    }

    public function setPass($p) {
        $this->password = $p;
    }

    public function getAdmin() {
        return $this->admin;
    }

    public function setAdmin($b) {
        $this->admin = $b;
    }

    public function getfName() {
        return $this->fname;
    }

    public function setfName($f) {
        $this->fname = $f;
    }

    public function getlName() {
        return $this->lname;
    }

    public function setlName($l) {
        $this->lname = $l;
    }

    public function getMI() {
        return $this->mi;
    }

    public function setMI($m) {
        $this->mi = $m;
    }

    public function getSection($i) {
        return $this->sections[$i];
    }

    public function getSections() {
        return $this->sections;
    }

    public function setSection($i, $s) {
        $this->sections[$i] = $s;
    }

    public function fillFromSql($e, $p) {
        //Connect to database
        require ('../dbconnect.php');

        $query = "SELECT * FROM `entity_instructor` WHERE `email` = :e AND `password` = :p";

        $statement = $pdo->prepare($query);
        $statement->bindParam(":e", $e);
        $statement->bindParam(":p", $p);
        $statement->execute();

        //Load data for instructor from sql into array
        $results = $statement->fetchAll(PDO::FETCH_ASSOC);

        //If there is no instuctor with that email and password, return -1
        if (count($results) == 0) {
            return -1;
        }

        //If there is an instructor, save their data
        $this->id = $results[0]["id_instructor"];
        $this->email = $results[0]["email"];
        $this->password = $results[0]["password"];
        $this->admin = $results[0]["is_admin"];
        $this->fname = $results[0]["first_name"];
        $this->lname = $results[0]["last_name"];
        $this->mi = $results[0]["mi"];

        //Then get instructors section data
        $query = "SELECT `entity_course`.`section_number`, `entity_course`.`course_number`, `entity_course`.`course_letter`, `enum_discipline`.`acyronym`, `entity_course`.`id_course` FROM `lab_tracker`.`xref_instructor_course` AS `xref_instructor_course`, `lab_tracker`.`entity_instructor` AS `entity_instructor`, `lab_tracker`.`entity_course` AS `entity_course`, `lab_tracker`.`enum_discipline` AS `enum_discipline` WHERE `xref_instructor_course`.`id_instructor` = `entity_instructor`.`id_instructor` AND `entity_course`.`id_course` = `xref_instructor_course`.`id_course` AND `enum_discipline`.`id_discipline` = `entity_course`.`id_disp` AND `entity_instructor`.`id_instructor` = :id";

        $statement = $pdo->prepare($query);
        $statement->bindParam(":id", $this->id);
        $statement->execute();
        //Load data for student from sql into useable object
        $results = $statement->fetchAll(PDO::FETCH_ASSOC);

        //Then close connection to database
        $pdo = null;
        $statement = null;

        //Fill section array
        for ($i = 0; $i < count($results); $i++) {
            $this->sections[$i] = new Section();
            $this->sections[$i]->id = $results[$i]["id_course"];
            $this->sections[$i]->courseLetter = $results[$i]["course_letter"];
            $this->sections[$i]->disc = $results[$i]["acyronym"];
            $this->sections[$i]->courseNum = $results[$i]["course_number"];
            $this->sections[$i]->sectionNum = $results[$i]["section_number"];
        }
    }

    public function addToSql() {
        //Connect to database
        require ('../../dbconnect.php');

        $query = "INSERT INTO `entity_instructor`(`is_admin`, `password`, `first_name`, `last_name`, `mi`, `email`) VALUES (:a,:p,:fn,:ln,:mi,:e)";

        $statement = $pdo->prepare($query);
        $statement->bindParam(":a", $this->admin);
        $statement->bindParam(":p", $this->password);
        $statement->bindParam(":fn", $this->fname);
        $statement->bindParam(":ln", $this->lname);
        $statement->bindParam(":mi", $this->mi);
        $statement->bindParam(":e", $this->email);

        $statement->execute();
        
        $pdo = null;
        $statment = null;
    }
    
    public function delFromSql(){
        //Connect to database
        require ('../dbconnect.php');

        $query = "DELETE FROM `entity_instructor` WHERE `id_instructor` = :id";

        $statement = $pdo->prepare($query);
        $statement->bindParam(":id", $this->id);

        $statement->execute();
    }
    public function updateSql($s) {
        //Connect to database
        require ('../dbconnect.php');

        $query = "UPDATE `entity_instructor` SET `is_admin`= :a,`password`= :p,`first_name`= :fn,`last_name`= :ln,`mi`= :mi,`email`= :e WHERE `id_instructor` = :id";

        $statement = $pdo->prepare($query);
        $statement->bindParam(":a", $this->admin);
        $statement->bindParam(":p", $this->password);
        $statement->bindParam(":fn", $this->fname);
        $statement->bindParam(":ln", $this->lname);
        $statement->bindParam(":mi", $this->mi);
        $statement->bindParam(":e", $this->email);
        $statement->bindParam(":id", $this->id);
        $statement->execute();

        if ($s != null) {
            for ($i = 0; $i < count($s); $i++) {
                $query = "DELETE FROM `xref_instructor_course` WHERE `id_course` = :id";

                $statement = $pdo->prepare($query);
                $statement->bindParam(":id", $s[$i]);

                $statement->execute();
            }
        }
    }
    
    public function addSection($sectNum) {
        for ($i = 0; $i < count($this->sections); $i++) {
            if ($this->sections[$i]->sectionNum == $sectNum) {
                return -1; //If new section matches a section aleady in, return -1
            }
        }
        //Connect to database
        require ('../dbconnect.php');

        $query = "SELECT * FROM `entity_course` WHERE `section_number` = :sn";
        $statement = $pdo->prepare($query);
        $statement->bindParam(":sn", $sectNum);
        $statement->execute();
        $results = $statement->fetchAll(PDO::FETCH_ASSOC);

        if (count($results) == 0) {
            return -2; // If there is no section with that #, return -2;
        }
        $id_course = $results[0]["id_course"];

        $query = "INSERT INTO `xref_instructor_course`(`id_instructor`, `id_course`) VALUES (:id,:cid)";

        $statement = $pdo->prepare($query);
        $statement->bindParam(":id", $this->id);
        $statement->bindParam(":cid", $id_course);
        $statement->execute();

        $pdo = null;
        $statment = null;
    }

    public function getSectionReport($sn) {
        //Connect to database
        require ('../dbconnect.php');

        $query = "SELECT `enum_discipline`.`acyronym`, `entity_course`.`course_number`, `entity_course`.`course_letter`, `entity_course`.`section_number`, `entity_student`.`first_name`, `entity_student`.`last_name`, `entity_student`.`id_student`, `xref_student_course`.`time` FROM `lab_tracker`.`entity_course` AS `entity_course`, `lab_tracker`.`enum_discipline` AS `enum_discipline`, `lab_tracker`.`xref_instructor_course` AS `xref_instructor_course`, `lab_tracker`.`entity_instructor` AS `entity_instructor`, `lab_tracker`.`xref_student_course` AS `xref_student_course`, `lab_tracker`.`entity_student` AS `entity_student` WHERE `entity_course`.`id_disp` = `enum_discipline`.`id_discipline` AND `xref_instructor_course`.`id_instructor` = `entity_instructor`.`id_instructor` AND `entity_course`.`id_course` = `xref_instructor_course`.`id_course` AND `entity_course`.`id_course` = `xref_student_course`.`id_course` AND `xref_student_course`.`id_student` = `entity_student`.`id_student` AND `entity_instructor`.`id_instructor` = :id AND `entity_course`.`section_number` = :sn";

        $statement = $pdo->prepare($query);
        $statement->bindParam(":id", $this->id);
        $statement->bindParam(":sn", $sn);
        $statement->execute();

        //Load data for student from sql into array
        $results = $statement->fetchAll(PDO::FETCH_ASSOC);
        return $results;
    }
}
