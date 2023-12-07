<?php
session_start();

// retrieve school and user IDs
$schoolId = isset($_POST["schoolId"]) ? $_POST["schoolId"] : null;
$userId = isset($_POST["userId"]) ? $_POST["userId"] : null;

// connect to the database
$dbservername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "COLLEGE_DATA";

$conn = new mysqli($dbservername, $dbusername, $dbpassword, $dbname);

// check that connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// check if the school is already in the database
$sqlCheck = "SELECT * FROM SAVED_SCHOOLS WHERE USER_ID = $userId AND SCHOOL_ID = $schoolId";
$resultCheck = mysqli_query($conn, $sqlCheck);

if ($resultCheck->num_rows === 0) {
    // school is not in the database, so insert it
    $sqlInsert = "INSERT INTO SAVED_SCHOOLS (USER_ID, SCHOOL_ID) VALUES ($userId, $schoolId)";
    $resultInsert = mysqli_query($conn, $sqlInsert);

    if (!$resultInsert) {
        // handle the insertion error, if any
        $response = array('status' => 'error', 'message' => mysqli_error($conn));
        echo json_encode($response);
        exit;
    }

    $response = array('status' => 'added');
    echo json_encode($response);
} else {
    $response = array('status' => 'exists');
    echo json_encode($response);
}

mysqli_close($conn);
exit;
?>