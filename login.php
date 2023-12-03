<html>

<head>

    <link rel="stylesheet" href="Login+Register.css">

</head>
<body>
<!--
<br>Hello, Welcome to College-Navi!<br>
Login Below:<br>
-->
<div class="center">

<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
    <?php
    session_start();

    include_once("data.php");

    // PROCESS INPUT USERNAME AND PASSWORD WHEN THEY ARE SUBMITTED
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $username = $_POST["username"];
        $password = $_POST["password"];


        $dbservername = "localhost";
        $dbusername = "root";
        $dbpassword = "";

        // Connect to database
        $conn = new mysqli($dbservername, $dbusername, $dbpassword);

        // Check that connection was successful
        if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
        }

        $result = mysqli_query($conn,"USE COLLEGE_DATA");

        // CHECK THAT USERS TABLE EXISTS AND TRY TO FIND SPECIFIED USER, PROVIDE ERROR MESSAGE IF USER[OR TABLE] DOES NOT EXIST OR IF PASSWORD IS INCORRECT
        // CHECKS THAT TABLE EXISTS
        if ( mysqli_num_rows(mysqli_query($conn,"SHOW TABLES LIKE 'USER_DATA'")) == 0 ){
            //print("ERROR: NO USERS TABLE IN DATABASE.");
            echo("<p style='text-align: center'><span style='color:red;'>ERROR</span>: No Account Created</p>");
            
        }
        //CHECK THAT SPECIFIED USER EXISTS
        else if ( mysqli_num_rows(mysqli_query($conn,"SELECT * FROM USER_DATA")) != 0 ){

            if( mysqli_num_rows( mysqli_query($conn,"SELECT * FROM USER_DATA WHERE USERNAME = '$username'") ) == 0){
                //print("ERROR: USERNAME OR PASSWORD INCORRECT");
                echo("<p style='text-align: center'><span style='color:red;'>ERROR</span>: Username or Password Incorrect</p>");
            }
            else{

                $user = mysqli_query($conn,"SELECT * FROM USER_DATA WHERE USERNAME = '$username'");

                $user_info = $user->fetch_assoc();

                $hash = $user_info["P_HASH"];

                if( password_verify($password,$hash) ){

                    //print("LOGIN SUCCESSFUL. Bringing You To Search Page...");
                    echo("<p style='text-align: center'>Login Successful. Bringing You To Search Page...</p>");
                    
                    
                    $_SESSION["USER_ID"] = $user_info["USER_ID"];
                    $_SESSION["SAT_SCORE"] = $user_info["SAT_SCORE"];
                    $_SESSION["USERNAME"] = $user_info["USERNAME"];

                    header("refresh:2;url=search.php");

                }
                else{
                    //print("ERROR: USERNAME OR PASSWORD INCORRECT");
                    echo("<p style='text-align: center'><span style='color:red;'>ERROR</span>: Username or Password Incorrect</p>");
                }

            }

        }
        else{
            //print("ERROR: NO USERS FOUND.");
            echo("<p style='text-align: center'>ERROR: NO USERS FOUND</p>");
        }

        // CLOSE CONNECTION TO DATABASE
        mysqli_close($conn);
    }
    ?>


    <img class="imgLogo" src='Images/College Navi Name - Standard.png'>
    <h2>LOG IN</h2>

    <label for="username">Username:</label>
    <input type="text" id="username" name="username" required>
    <br>

    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>
    <br>

    <!--<input type="submit" value="LOG IN">-->
    <button type="submit" value="LOG IN">Log In</button>
    <br><br><br>

    <hr>
    <p>Need to create an account?</p>
    <a href="register.php">Register Here</a>
    <br><br>
    <a href="index.php">Return To Start Page</a>
  
</form>
</div>

</body>

</html>