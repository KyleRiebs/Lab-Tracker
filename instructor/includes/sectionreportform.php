<?php
echo "Select the class you want to view a report of:</p>";
echo "<form action=\"displayreport.php\" method=\"post\">";

$classes = $currInst->getSections();
for ($i = 0; $i < count($classes); $i++) {
    echo "<input type = \"radio\" name=\"classes\" value=\"" . $classes[$i]->sectionNum . "\"\>" . $classes[$i]->fullName() . "<br>";
}

echo "<br>";
echo "<button type=\"submit\">View</button> ";
echo "<button type=\"submit\" formaction=\"./addsectform.php\">Add section</button>";
echo "</form>";
?>

