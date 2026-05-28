<?php
include 'functions.php';

$studentName = "";
$average = "";
$result = "";

if(isset($_POST['submit']))
{
    $studentName = $_POST['studentName'];

    $mark1 = $_POST['mark1'];
    $mark2 = $_POST['mark2'];
    $mark3 = $_POST['mark3'];

    $average = calculateAverage($mark1, $mark2, $mark3);

    $result = getPerformance($average);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Performance Module</title>
</head>

<body>

<h1>Student Performance Module</h1>

<form method="POST">

    <label>Student Name:</label><br>
    <input type="text" name="studentName" required><br><br>

    <label>Subject 1 Mark:</label><br>
    <input type="number" name="mark1" required><br><br>

    <label>Subject 2 Mark:</label><br>
    <input type="number" name="mark2" required><br><br>

    <label>Subject 3 Mark:</label><br>
    <input type="number" name="mark3" required><br><br>

    <input type="submit" name="submit" value="Check Performance">

</form>

<?php
if($average != "")
{
    echo "<h3>Student: $studentName</h3>";
    echo "<h3>Average: " . number_format($average,2) . "%</h3>";
    echo "<h3>Result: $result</h3>";
}
?>

<br>
<a href="index.php">Back to Main Menu</a>

</body>
</html>