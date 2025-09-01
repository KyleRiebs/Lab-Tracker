<?php
session_start();
$_SESSION["loggedIn"] = false;
$_SESSION["email"] = "";
$_SESSION["pass"] = "";
$_SESSION["createErr"] = "";
?>

<?php
include ('includes/header.php');
?>

<form method="post" action="instructorhandler.php">
    <div id=login>
        <label>Email:</label>
        <input type="email" name="email">
        <br>
        <label>Password:</label>
        <input type="password" name="pass">
        <br> <br>
        <input type="submit" value="Login">
    </div>
</form>

<br>

<div id="response">
    <?php
        if ($_SESSION["badLogin"]){
            echo "Invalid email or password!";
            $_SESSION["badLogin"] = false;
        }
    ?>
</div>

<?php
include ('includes/footer.html');
?>
