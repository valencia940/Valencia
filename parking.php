<?php
include 'functions.php';

$studentName = "";
$vehicleType = "";
$fee = "";

if(isset($_POST['submit']))
{
    $studentName = $_POST['studentName'];
    $vehicleType = $_POST['vehicleType'];

    $fee = calculateParkingFee($vehicleType);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Parking Permit Module</title>
</head>

<body>

<h1>Parking Permit Module</h1>

<form method="POST">

    <label>Student Name:</label><br>
    <input type="text" name="studentName" required><br><br>

    <label>Vehicle Type:</label><br>

    <select name="vehicleType">
        <option>Car</option>
        <option>Motorbike</option>
        <option>Bicycle</option>
    </select>

    <br><br>

    <input type="submit" name="submit" value="Calculate Permit Fee">

</form>

<?php
if($fee != "")
{
    echo "<h3>Student: $studentName</h3>";
    echo "<h3>Vehicle Type: $vehicleType</h3>";
    echo "<h3>Permit Fee: R$fee</h3>";
}
?>

<br>
<a href="index.php">Back to Main Menu</a>

</body>
</html>