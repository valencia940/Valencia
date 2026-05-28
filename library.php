<?php
include 'functions.php';

$studentName = "";
$bookTitle = "";
$daysLate = "";
$fine = "";

if(isset($_POST['submit']))
{
    $studentName = $_POST['studentName'];
    $bookTitle = $_POST['bookTitle'];
    $daysLate = $_POST['daysLate'];

    $fine = calculateFine($daysLate);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Borrowing Module</title>
</head>

<body>

<h1>Library Borrowing Module</h1>

<form method="POST">

    <label>Student Name:</label><br>
    <input type="text" name="studentName" required><br><br>

    <label>Book Title:</label><br>
    <input type="text" name="bookTitle" required><br><br>

    <label>Days Late:</label><br>
    <input type="number" name="daysLate" required><br><br>

    <input type="submit" name="submit" value="Calculate Fine">

</form>

<?php
if($fine !== "")
{
    echo "<h3>Student: $studentName</h3>";
    echo "<h3>Book: $bookTitle</h3>";
    echo "<h3>Fine Amount: R$fine</h3>";
}
?>

<br>
<a href="index.php">Back to Main Menu</a>

</body>
</html>