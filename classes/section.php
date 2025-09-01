<?php
/**
 * Description of Section
 *
 * @author Kyle
 */
class Section {
    public $sectionNum;
    public $disc;
    public $courseNum;
    public $courseLetter;
    public $id;
    public $name;
    
    public function fullName(){
        return $this->disc ."-". $this->courseNum. $this->courseLetter ."-". $this->sectionNum;
    }
    
    public function fillFromSql($sn){
        //Connect to database
        require ('../dbconnect.php');
        
        $query = "SELECT `entity_course`.`id_course`, `entity_course`.`name`, `enum_discipline`.`acyronym`, `entity_course`.`course_number`, `entity_course`.`course_letter`, `entity_course`.`section_number` FROM `lab_tracker`.`enum_discipline` AS `enum_discipline`, `lab_tracker`.`entity_course` AS `entity_course` WHERE `enum_discipline`.`id_discipline` = `entity_course`.`id_disp` AND `entity_course`.`section_number` = :sn";
        
        $statement = $pdo->prepare($query);
        $statement->bindParam(":sn", $sn);
        $statement->execute();
        
        //Load data for student from sql into array
        $results = $statement->fetchAll(PDO::FETCH_ASSOC);
        
        $this->sectionNum = $results[0]["section_number"];
        $this->disc = $results[0]["acyronym"];
        $this->courseNum = $results[0]["course_number"];
        $this->courseLetter = $results[0]["course_letter"];
        $this->id = $results[0]["id_course"];
        $this->name = $results[0]["name"];
    }
    
    public function addToSql() {
        //Connect to database
        require ('../../dbconnect.php');

        $query = "INSERT INTO `entity_course`(`name`, `course_number`, `course_letter`, `section_number`, `id_disp`) VALUES (:n,:cn,:cl,:sn,:disc)";

        $statement = $pdo->prepare($query);
        $statement->bindParam(":n", $this->name);
        $statement->bindParam(":cn", $this->courseNum);
        $statement->bindParam(":cl", $this->courseLetter);
        $statement->bindParam(":sn", $this->sectionNum);
        
        if ($this->disc == "CIS") $this->disc = 1;
        else $this->disc = 2;
        $statement->bindParam(":disc", $this->disc);

        $statement->execute();
    }
    
    public function delFromSql(){
        //Connect to database
        require ('../dbconnect.php');

        $query = "DELETE FROM `entity_course` WHERE `section_number` = :sn";

        $statement = $pdo->prepare($query);
        $statement->bindParam(":sn", $this->sectionNum);

        $statement->execute();
        
        //Delete all connections to this course since its gone now
        $query = "DELETE FROM `xref_instructor_course` WHERE `id_course` = :id";
        
        $statement = $pdo->prepare($query);
        $statement->bindParam(":id", $this->id);

        $statement->execute();
        
        $query = "DELETE FROM `xref_student_course` WHERE `id_course` = :id";
        
        $statement = $pdo->prepare($query);
        $statement->bindParam(":id", $this->id);

        $statement->execute();
    }
    
    public function updateSql(){
        //Connect to database
        require ('../dbconnect.php');

        $query = "UPDATE `entity_course` SET `name`= :n,`course_number`= :cn,`course_letter`= :cl,`section_number`= :sn,`id_disp`= :d WHERE `id_course` = :id";

        $statement = $pdo->prepare($query);
        $statement->bindParam(":n", $this->name);
        $statement->bindParam(":cn", $this->courseNum);
        $statement->bindParam(":cl", $this->courseLetter);
        $statement->bindParam(":sn", $this->sectionNum);
        $statement->bindParam(":d", $this->disc);
        $statement->bindParam(":id", $this->id);
        $statement->execute();
    }
    
}
