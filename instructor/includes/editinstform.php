<?php
$currInst = new Instructor();
$currInst->fillFromSql($_POST["e"],$_POST["p"]);
?>

<div id="login">
    <form action="edithandler.php" method="post">
        <input type='hidden' id='id' name='id' value='<?php echo $currInst->getID() ?>'>
        <input type='hidden' id='e' name='e' value='<?php echo $currInst->getEmail() ?>'>
        <input type='hidden' id='p' name='p' value='<?php echo $currInst->getPass() ?>'>
        <label for="email">Email:</label>
        <input type="email" name="email" value="<?php echo $currInst->getEmail() ?>" required>
        <br>
        <label for="pass">Password:</label>
        <input type="text" name="pass" value="<?php echo $currInst->getPass() ?>" required>
        <br>
        <label for="fname">First Name:</label>
        <input type="text" name="fname" value="<?php echo $currInst->getfName() ?>" maxlength="20" required>
        <br>
        <label for="fname">Last Name:</label>
        <input type="text" name="lname" value="<?php echo $currInst->getlName() ?>" maxlength="20" required>
        <br>
        <label for="mi">Middle Initial:</label>
        <input type="text" name="mi" value="<?php echo $currInst->getMI() ?>" maxlength="1" pattern="[A-Za-z]{1}" required>
        <br>
        <label for="admin">Admin:</label>
        Yes<input type="radio" name="admin" value="1" <?php if ($currInst->getAdmin()) echo "checked"?>>
        No<input type="radio" name="admin" value="0" <?php if (!$currInst->getAdmin()) echo "checked"?>>

        <?php
        echo "<br>Select any classes you want to remove from the student account<br>";
        //For each section the student is in, prompt to delete section
        for ($i = 0; $i < count($currInst->getSections()); $i++) {
            echo '<input type="checkbox" name="'.$i.'" value="'.$currInst->getSections()[$i]->id.'>';
            echo '<label for="'.$i.'>'.$currInst->getSections()[$i]->fullName().'</label>';
            echo '<br>';
        }
        ?>
        <br><br>
        <input type="submit" value="Save">
        <button type="reset">Reset to current values</button>

    </form>
</div>
