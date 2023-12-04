<?php
    session_start();

    // Retrieve school id number from the result page
    $ID = isset($_GET["schoolnum2"]) ? $_GET["schoolnum2"] : null;

    // Retrieve user id
    $userID = isset($_GET["userid2"]) ? $_GET["userid2"] : null;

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

    // Delete selected school from SAVED_SCHOOLS
    $sql = "DELETE FROM SAVED_SCHOOLS WHERE USER_ID = $userID AND SCHOOL_ID = $ID";
    $updateCollege = mysqli_query($conn, $sql);


    mysqli_close($conn);

    header("Location: checklist.php");
    exit;
?>
