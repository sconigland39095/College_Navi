<?php
    session_start();

    // Retrieve school id number from the result page
    $ID = isset($_GET["schoolnum"]) ? $_GET["schoolnum"] : null;

    // Retrieve user id
    $userID = isset($_GET["userid"]) ? $_GET["userid"] : null;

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

    // flip the value of isApplied, (Incomplete -> Complete) or (Complete -> Incomplete)
    $sql = "UPDATE SAVED_SCHOOLS SET IS_APPLIED = NOT IS_APPLIED WHERE USER_ID = $userID AND SCHOOL_ID = $ID";
    $updateCollege = mysqli_query($conn, $sql);
    
    mysqli_close($conn);

    header("Location: checklist.php");
    exit;
?>
