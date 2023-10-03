
<?php






// PROCESS INPUT USERNAME AND PASSWORD WHEN THEY ARE SUBMITTED
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    print("U: " . $username . " ");
    print("P: " . $password . " ");


    $dbservername = "localhost";
    $dbusername = "root";
    $dbpassword = "password";

    // Connect to database
    $conn = new mysqli($dbservername, $dbusername, $dbpassword);

    // Check that connection was successful
    if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
    }



    // CHECK THAT USERS TABLE EXISTS AND TRY TO FIND SPECIFIED USER, PROVIDE ERROR MESSAGE IF USER[OR TABLE] DOES NOT EXIST OR IF PASSWORD IS INCORRECT
    // CHECKS THAT TABLE EXISTS
    if ( mysqli_num_rows(mysqli_query($conn,"SHOW TABLES LIKE 'USERS.MAIN_USERS'")) == 0 ){

        print("USER NOT FOUND.");
        
    }
    //CHECK THAT SPECIFIED USER EXISTS
    else if ( mysqli_num_rows(mysqli_query($conn,"SELECT * FROM 'USERS.MAIN_USERS'")) != 0 ){



        //TO DO

    }
    else{

        //TO DO

    }


    





    // CLOSE CONNECTION TO DATABASE
    mysqli_close($conn);


}



?>




<html>
<head>



</head>
<body>

<br>Hello, Welcome to College-Navi!<br>
Login Below:<br>

<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
  <label for="username">Username:</label><br>
  <input type="text" id="username" name="username" required><br>
  <label for="password">Password:</label><br>
  <input type="password" id="password" name="password" required><br>
  <input type="submit" value="LOG IN">
  <hr>
  <p>Need to create an account?</p><a href="register.php">Register</a>


</form>




</body>

</html>