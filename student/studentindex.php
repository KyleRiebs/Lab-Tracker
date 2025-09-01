<?php
//Reset all session variables
session_start();
session_unset();
$_SESSION["badLogin"] = false;
$_SESSION["addError"] = false;
$_SESSION["loggedIn"] = false;
?>

<?php
include ('includes/header.html');
include ('includes/loginform.html');
?>

<div id="response">
    <a href="registerform.php">Register</a>
</div>

<?php
include ('includes/footer.html');
?>