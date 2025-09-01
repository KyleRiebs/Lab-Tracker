<?php
$currSect = new Section();
$currSect->fillFromSql($id);
?>

<div id="login">
    <form action="edithandler.php" method="post">
        <input type='hidden' id='id' name='id' value='<?php echo $currSect->sectionNum ?>'>
        <label for="sectnum">Section Number:</label>
        <input type="text" name="snum" value="<?php echo $currSect->sectionNum ?>" pattern="[0-9]{5}" title="5 Digit Section Number" required>
        <br>
        <label for="disc">Discipline:</label>
        <select name="disc">
            <option value="1" <?php if ($currSect->disc == "CIS") echo "selected" ?>>CIS</option>
        <option value="2" <?php if ($currSect->disc == "CSC") echo "selected" ?>>CSC</option>
        </select><br>
        <label for="cnum">Course Number:</label>
        <input type="text" name="cnum" value="<?php echo $currSect->courseNum ?>" maxlength="4" pattern="[0-9]{1-4}" title="1-4 Digit Course Number" required>
        <br>
        <label for="clet">Course Letter:</label>
        <input type="text" name="clet" value="<?php echo $currSect->courseLetter ?>" maxlength="1" pattern="[A-Za-z]{1}" title="1 Letter">
        <br>
        <label for="name">Name:</label>
        <input type="text" name="name" value="<?php echo $currSect->name ?>" maxlength="50" required>
        <br><br>
        <input type="submit" value="Save">
        <button type="reset">Reset to current values</button>

    </form>
</div>