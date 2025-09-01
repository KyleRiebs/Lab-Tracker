<?php

/**
 * Description of Student
 *
 * @author Kyle
 */
include_once ("section.php");

class Student {

    private $idNum;
    private $fname;
    private $lname;
    private $sessionStart;
    private $inLab;
    private $currSessionClass;
    private $currSessionCIndex;
    private $sections = [];
    private $sectionTimes = [];

    public function getID() {
        return $this->idNum;
    }

    public function setID($id) {
        $this->idNum = $id;
    }

    public function getfName() {
        return $this->fname;
    }

    public function setfName($n) {
        $this->fname = $n;
    }

    public function getlName() {
        return $this->lname;
    }

    public function setlName($n) {
        $this->lname = $n;
    }

    public function getSessionStart() {
        return $this->sessionStart;
    }

    public function setSessionStart($n) {
        $this->sessionStart = $n;
    }

    public function getInLab() {
        return $this->inLab;
    }

    public function setInLab($b) {
        $this->inLab = $b;
    }

    public function getCurrClass() {
        return $this->currSessionClass;
    }

    public function setCurrClass($c) {
        $this->currSessionClass = $c;
    }

    public function getSections() {
        return $this->sections;
    }

    public function fillFromSql($id) {
        //Connect to database
        require ('../dbconnect.php');

        $query = "SELECT `first_name`, `last_name`, `session_start`, `id_student` FROM `lab_tracker`.`entity_student` AS `entity_student` WHERE `id_student` = :id";

        $statement = $pdo->prepare($query);
        $statement->bindParam(":id", $id);
        $statement->execute();
        //Load data for student from sql into array
        $results = $statement->fetchAll(PDO::FETCH_ASSOC);

        //If there is no student with that ID, return -1
        if (count($results) == 0) {
            return -1;
        }

        //If there is a student, save their data
        $this->idNum = $id;
        $this->fname = $results[0]["first_name"];
        $this->lname = $results[0]["last_name"];
        $this->sessionStart = $results[0]["session_start"];

        //Prepare course data statement and execute query
        $query = "SELECT `entity_student`.`first_name`, `entity_student`.`last_name`, `entity_student`.`session_start`, `enum_discipline`.`acyronym`, `entity_course`.`course_number`, `entity_course`.`course_letter`, `entity_course`.`section_number`, `xref_student_course`.`id_course`, `xref_student_course`.`time`, `xref_student_course`.`in_lab` FROM `lab_tracker`.`xref_student_course` AS `xref_student_course`, `lab_tracker`.`entity_student` AS `entity_student`, `lab_tracker`.`entity_course` AS `entity_course`, `lab_tracker`.`enum_discipline` AS `enum_discipline` WHERE `xref_student_course`.`id_student` = `entity_student`.`id_student` AND `xref_student_course`.`id_course` = `entity_course`.`id_course` AND `enum_discipline`.`id_discipline` = `entity_course`.`id_disp` AND `xref_student_course`.`id_student` = :id";

        $statement = $pdo->prepare($query);
        $statement->bindParam(":id", $id);
        $statement->execute();
        //Load data for student from sql into useable object
        $results = $statement->fetchAll(PDO::FETCH_ASSOC);

        //Then close connection to database
        $pdo = null;
        $statement = null;

        //Set remaining object values
        $this->inLab = false;
        $this->currSessionClass = -1;
        //See if student is currently in lab
        for ($i = 0; $i < count($results); $i++) {
            if ($results[$i]["in_lab"]) {
                $this->inLab = true;
                $this->currSessionClass = $results[$i]["id_course"];
                $this->currSessionCIndex = $i;
            }
            $this->sectionTimes[$i] = $results[$i]["time"];
        }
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

    public function saveToSql() {
        //Connect to database
        require ('../dbconnect.php');

        //Save data for student table
        $query = "UPDATE `entity_student` SET `id_student`= :id,`first_name`= :fn,`last_name`= :ln,`session_start`= :sessStart WHERE `id_student` = :id2";

        $statement = $pdo->prepare($query);
        $statement->bindParam(":id", $this->idNum);
        $statement->bindParam(":fn", $this->fname);
        $statement->bindParam(":ln", $this->lname);
        $statement->bindParam(":sessStart", $this->sessionStart);
        $statement->bindParam(":id2", $this->idNum);

        $statement->execute();

        //If saving after logging in
        if ($this->inLab) {
            //Save section that you are logged into in xref table
            $query = "UPDATE `xref_student_course` SET `in_lab`='1' WHERE `id_student` = :id AND `id_course` = :c";
            $statement = $pdo->prepare($query);
            $statement->bindParam(":id", $this->idNum);
            $statement->bindParam(":c", $this->currSessionClass);
            $statement->execute();
        } else {
            //Unset in_lab and save time in lab
            $query = "UPDATE `xref_student_course` SET `in_lab`='0', `time` = :t WHERE `id_student` = :id AND `id_course` = :c";
            $statement = $pdo->prepare($query);
            if ((time() - $this->sessionStart) <= 14400) {
                $newTime = $this->sectionTimes[$this->currSessionCIndex] + (time() - $this->sessionStart);
            } else {
                $newTime = $this->sectionTimes[$this->currSessionCIndex];
            }
            $this->sectionTimes[$this->currSessionCIndex] = $newTime;
            $statement->bindParam(":t", $newTime);
            $statement->bindParam(":id", $this->idNum);
            $statement->bindParam(":c", $this->currSessionClass);

            $statement->execute();
        }

        $pdo = null;
        $statment = null;
    }

    public function addToSql() {
        //Connect to database
        require ('../dbconnect.php');

        $query = "INSERT INTO `entity_student`(`id_student`, `first_name`, `last_name`, `session_start`) VALUES (:id,:fn,:ln,'0')";

        $statement = $pdo->prepare($query);
        $statement->bindParam(":id", $this->idNum);
        $statement->bindParam(":fn", $this->fname);
        $statement->bindParam(":ln", $this->lname);

        $statement->execute();
    }

    public function delFromSql() {
        //Connect to database
        require ('../dbconnect.php');

        $query = "DELETE FROM `entity_student` WHERE `id_student` = :id";

        $statement = $pdo->prepare($query);
        $statement->bindParam(":id", $this->idNum);

        $statement->execute();
    }

    public function updateSql($s) {
        //Connect to database
        require ('../dbconnect.php');

        $query = "UPDATE `entity_student` SET `first_name`= :fn,`last_name`= :ln WHERE `id_student`= :id";

        $statement = $pdo->prepare($query);
        $statement->bindParam(":id", $this->idNum);
        $statement->bindParam(":fn", $this->fname);
        $statement->bindParam(":ln", $this->lname);
        $statement->execute();
        
        if ($s != null) {
            for ($i = 0; $i < count($s); $i++) {
                $query = "DELETE FROM `xref_student_course` WHERE `id_course` = :id";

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

        $query = "INSERT INTO `xref_student_course`(`id_student`, `id_course`, `time`, `in_lab`) VALUES (:id,:cid,'0','0')";

        $statement = $pdo->prepare($query);
        $statement->bindParam(":id", $this->idNum);
        $statement->bindParam(":cid", $id_course);
        $statement->execute();

        $pdo = null;
        $statment = null;
    }

    private function formatedTime($i) {
        $temp = $this->sectionTimes[$i];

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

    public function print() {
        echo "Name: " . $this->fname . " " . $this->lname . "<br>";
        echo "<br>";
        for ($i = 0; $i < count($this->sections); $i++) {
            echo $this->sections[$i]->fullName() . " with " . $this->formatedTime($i) . "<br>";
        }
    }
}
