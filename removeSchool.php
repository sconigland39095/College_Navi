<?php
// removeSchool.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // retrieve the data from the AJAX request
    $userID = $_POST["userID"];
    $schoolID = $_POST["schoolID"];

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

    // fetch the updated IS_APPLIED value
    $sqlFetch = "SELECT IS_APPLIED FROM SAVED_SCHOOLS WHERE USER_ID = '$userID' AND SCHOOL_ID = '$schoolID'";
    $resultFetch = mysqli_query($conn, $sqlFetch);

    // remove the school from the SAVED_SCHOOLS table
    $sql = "DELETE FROM SAVED_SCHOOLS WHERE USER_ID = '$userID' AND SCHOOL_ID = '$schoolID'";
    $removeSchool = mysqli_query($conn, $sql);


    // fetch the school name
    $sqlSchoolName = "SELECT NAME FROM MAIN_DATA WHERE ID = '$schoolID'";
    $resultSchoolName = mysqli_query($conn, $sqlSchoolName);

    if ($resultFetch && $resultSchoolName) {
        $row = $resultFetch->fetch_assoc();
        $rowSchoolName = $resultSchoolName->fetch_assoc();

        if ($row !== null && $rowSchoolName !== null) {
            // send the updated IS_APPLIED value and school name as a response
            $response = [
                'isApplied' => $row['IS_APPLIED'],
                'schoolName' => $rowSchoolName['NAME'],
            ];

            echo json_encode($response);
        } else {
            // handle the error if fetching fails
            echo "Error fetching updated value";
        }
    } else {
        // handle the error if fetching fails
        echo "Error fetching updated value";
    }

    mysqli_close($conn);
    }
?>