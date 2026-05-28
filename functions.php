<?php

// Function to calculate parking fees
function calculateParkingFee($vehicleType)
{
    if($vehicleType == "Car")
    {
        return 500;
    }
    elseif($vehicleType == "Motorbike")
    {
        return 250;
    }
    else
    {
        return 150;
    }
}

// Function to check overdue books
function calculateFine($daysLate)
{
    if($daysLate > 0)
    {
        return $daysLate * 10;
    }
    else
    {
        return 0;
    }
}

// Function to calculate average marks
function calculateAverage($mark1, $mark2, $mark3)
{
    return ($mark1 + $mark2 + $mark3) / 3;
}

// Function to determine performance level
function getPerformance($average)
{
    if($average >= 75)
    {
        return "Distinction";
    }
    elseif($average >= 50)
    {
        return "Pass";
    }
    else
    {
        return "Fail";
    }
}

?>