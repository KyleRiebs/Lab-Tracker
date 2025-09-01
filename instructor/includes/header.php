<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Kyle Riebeling's Lab Tracker</title>

        <link href="../main.css" type="text/css" rel="stylesheet">
        <link href="./includes/instructor.css" type="text/css" rel="stylesheet">

    </head>

    <body>

        <header>
            <a href="../student/studentindex.php" style="float:left">Kyle Riebeling's Lab Tracker</a>
            <a href="./instructorindex.php" style="max-width: 200px">
                <?php
                if ($_SESSION["loggedIn"] == true) {
                    echo "Log Out";
                } else
                    echo "Instructor Login";
                ?>
            </a>
            <div id="menu">
                <?php
                if ($_SESSION["loggedIn"] == true) {
                    if ($currInst->getAdmin()) {
                        echo "<a href=\"../instructor/allsections.php\">View all sections</a>";
                        echo "<a href=\"../instructor/allstudents.php\">View all students</a>";
                        echo "<a href=\"../instructor/allinstructors.php\">View all instructors</a>";
                        echo "<a href=\"../instructor/instructorhandler.php\">View your sections</a>";
                    }
                }
                ?>
            </div>

        </header>