<?php
// updateGPA.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // retrieve the data from the AJAX request
    $userID = $_POST["userID"];
    $gpa = $_POST["gpa"];

    // connect to the database
    $dbservername = "localhost";
    $dbusername = "root";
    $dbpassword = "";
    $dbname = "COLLEGE_DATA";

    $conn = new mysqli($dbservername, $dbusername, $dbpassword, $dbname);

    // check that the connection was successful
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // update the GPA in the database
    $sql = "UPDATE USER_DATA SET GPA = '$gpa' WHERE USER_ID = '$userID'";
    $updateGPA = mysqli_query($conn, $sql);

    mysqli_close($conn);

    echo "Update successful!";
}
?>
