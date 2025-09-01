<?php
session_start();
include_once ("../classes/instructor.php");
if (!$_SESSION["loggedIn"]) {
    $_SESSION["loggedIn"] = true;
    $email = $_POST["email"];
    $pass = $_POST["pass"];
}else{
    $email = $_SESSION["email"];
    $pass = $_SESSION["pass"];
}
$currInst = new Instructor();
$result = $currInst->fillFromSql($email, $pass);
?>

<?php
include ('includes/header.php');
?>

<div id="login">
    <?php
    if ($result != -1) {
        //If instructor found, save login info to session
        $_SESSION["email"] = $email;
        $_SESSION["pass"] = $pass;
        //Then, default prompt to display students in their sections
        include ('includes/sectionreportform.php');
        
        if ($_SESSION["addError"] != ""){
            echo "<br>" . $_SESSION["addError"];
            $_SESSION["addError"] = "";
        }
    } else {
        $_SESSION["badLogin"] = true;
        header("Location: ./instructorindex.php");
    }
    ?>
</div>

<?php
include ('includes/footer.html');
?>