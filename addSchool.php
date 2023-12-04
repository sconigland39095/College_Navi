<?php
session_start();

// Retrieve school id number from the result page
$ID = isset($_GET["schoolnumADD"]) ? $_GET["schoolnumADD"] : null;

// Retrieve user id
$userID = isset($_GET["useridADD"]) ? $_GET["useridADD"] : null;

// Connect to the database
$dbservername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "COLLEGE_DATA";

$conn = new mysqli($dbservername, $dbusername, $dbpassword, $dbname);

// Check that connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the school is already in the database
$sqlCheck = "SELECT * FROM SAVED_SCHOOLS WHERE USER_ID = $userID AND SCHOOL_ID = $ID";
$resultCheck = mysqli_query($conn, $sqlCheck);

if ($resultCheck->num_rows === 0) {
    // School is not in the database, so insert it
    $sqlInsert = "INSERT INTO SAVED_SCHOOLS (USER_ID, SCHOOL_ID) VALUES ($userID, $ID)";
    $resultInsert = mysqli_query($conn, $sqlInsert);

    if (!$resultInsert) {
        // Handle the insertion error, if any
        die("Error: " . mysqli_error($conn));
    }
}

mysqli_close($conn);

header("Location: result.php");
exit;
?>
