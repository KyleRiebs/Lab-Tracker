<?php
$currStu = new Student();
$currStu->fillFromSql($id);
?>

<div id="login">
    <form action="edithandler.php" method="post">
        <input type='hidden' id='id' name='id' value='<?php echo $currStu->getID() ?>'>
        <label for="fname">First Name:</label>
        <input type="text" name="fname" value="<?php echo $currStu->getfName() ?>" maxlength="20" required>
        <br>
        <label for="fname">Last Name:</label>
        <input type="text" name="lname" value="<?php echo $currStu->getlName() ?>" maxlength="20" required>
        <br>


        <?php
        echo "<br>Select any classes you want to remove from the student account<br>";
        //For each section the student is in, prompt to delete section
        for ($i = 0; $i < count($currStu->getSections()); $i++) {
            echo '<input type="checkbox" name="'.$i.'" value="'.$currStu->getSections()[$i]->id.'">';
            echo '<label for="'.$i.'">'.$currStu->getSections()[$i]->fullName().'</label>';
            echo '<br>';
        }
        ?>
        <br><br>
        <input type="submit" value="Save">
        <button type="reset">Reset to current values</button>

    </form>
</div>