<?php
// updateSatScore.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // retrieve the data from the AJAX request
    $userID = $_POST["userID"];
    $satScore = $_POST["satScore"];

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

    // update the SAT score in the database
    $sql = "UPDATE USER_DATA SET SAT_SCORE = '$satScore' WHERE USER_ID = '$userID'";
    $updateSatScore = mysqli_query($conn, $sql);

    mysqli_close($conn);

    echo "SAT Score updated successfully!";
}
?>
