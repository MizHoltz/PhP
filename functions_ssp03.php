<?php
// Open a table with a caption and headers
function fn_tableOpen($caption)
{
    echo "<table class='scheduleTable'>";
    echo "<caption>$caption</caption>";
    echo "<tr>";
    echo "<th>Day</th>";
    echo "<th>Details</th>";
    echo "<th>Time</th>";
    echo "</tr>";
}

// Close the table with no paramaters
function fn_tableClose()
{
    echo "</table>";
    echo "<br/><br/>";
}

//This will highlight the header rows
function fn_tableRowCurrent($day, $details, $time)
{
    echo "<tr style='background-color:#FFFF66;'>";
    echo "<td>$day</td>";
    echo "<td>$details</td>";
    echo "<td>$time</td>";
    echo "</tr>";
}

// Function for the rows without highlights
function fn_tableRow($day, $details, $time)
{
    echo "<tr>";
    echo "<td>$day</td>";
    echo "<td>$details</td>";
    echo "<td>$time</td>";
    echo "</tr>";
}

// Function for the day of week with an if else statement
function fn_dayOfWeek($dayNumber)
{
    if ($dayNumber == 1)
        return "Monday";
    else if ($dayNumber == 2)
        return "Tuesday";
    else if ($dayNumber == 3)
        return "Wednesday";
    else if ($dayNumber == 4)
        return "Thursday";
    else if ($dayNumber == 5)
        return "Friday";
    else if ($dayNumber == 6)
        return "Saturday";
    else if ($dayNumber == 7)
        return "Sunday";
    else
        return "Invalid";
}

// Function for the details by using a switch statement
function fn_dayDetails($dayNumber)
{
    switch ($dayNumber) {
        case 1:
            return "Read chapters and take notes";
        case 2:
            return "Study notes and practice writing code";
        case 3:
            return "Take chapter quizzes.";
        case 4:
            return "Start on homework ask questions along the way";
        case 5:
            return "Continue homework and review areas of struggle";
        case 6:
            return "Turn in homework and look over next portions";
        case 7:
            return "Rest and reset.";
        default:
            return "Invalid number";
    }
}

// Function for time using an if else/if statement
function fn_dayTime($dayNumber)
{
    if ($dayNumber == 1 || $dayNumber == 2)
        return "2 hours";
    else if ($dayNumber == 3)
        return "4 hours";
    else if ($dayNumber == 4)
        return "1 hour";
    else if ($dayNumber == 5)
        return "3 hours";
    else if ($dayNumber == 6)
        return "Maybe";
    else if ($dayNumber == 7)
        return "No studying";
    else
        return "Invalid";
}
