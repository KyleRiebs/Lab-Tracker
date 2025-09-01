<?php
include ('includes/header.html');
?>

<form action="registerstudent.php" method="post">
    <div id=login> 
        <label for="studentID">Student ID:</label>
        <input type="text" name="studentID" pattern="[0-9]{7}" title="7 Digit Student ID Number" required>
        <br>
        <label for="fname">First Name:</label>
        <input type="text" name="fname" maxlength="20" required>
        <br>
        <label for="lname">Last Name:</label>
        <input type="text" name="lname" maxlength="30" required>
        <br> <br>
        <button type="submit">Register</button>
    </div>
</form>

<?php
include ('includes/footer.html');
?>