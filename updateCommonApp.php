<?php
    // updateCommonApp.php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // retrieve the data from the AJAX request
        $userID = $_POST["userID"];
        $commonAppStatus = $_POST["commonAppStatus"];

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
        var_dump($commonAppStatus);

        if ($commonAppStatus == "true") {
            $commonAppStatus = 1;
        } else {
            $commonAppStatus = 0;
        }

        // update the commonAppStatus in the database
        $sql = "UPDATE USER_DATA SET HAS_COMMONAPP = '$commonAppStatus' WHERE USER_ID = '$userID'";
        $updateCollege = mysqli_query($conn, $sql);

        mysqli_close($conn);

        echo "Update successful!";
    }
?>
