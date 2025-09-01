<?php
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ./studentindex.php");
}
?>

<?php
include ('includes/header.html');
?>

<form action="addsection.php" method="post">
    <div id=login> 
        <label for="sectNum">Section Number:</label>
        <input type="text" name="sectNum" pattern="[0-9]{5}" title="5 Digit Section Number" required>
        <br> <br>
        <button type="submit">Add Section</button>
    </div>
</form>

<?php
include ('includes/footer.html');
?>

