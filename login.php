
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

        print("ERROR: NO USERS TABLE IN DATABASE.");
        
    }
    //CHECK THAT SPECIFIED USER EXISTS
    else if ( mysqli_num_rows(mysqli_query($conn,"SELECT * FROM USER_DATA")) != 0 ){

        if( mysqli_num_rows( mysqli_query($conn,"SELECT * FROM USER_DATA WHERE USERNAME = '$username'") ) == 0){
            print("ERROR: USERNAME OR PASSWORD INCORRECT");
        }
        else{

            $user = mysqli_query($conn,"SELECT * FROM USER_DATA WHERE USERNAME = '$username'");

            $user_info = $user->fetch_assoc();

            $hash = $user_info["P_HASH"];

            if( password_verify($password,$hash) ){

                print("LOGIN SUCCESSFUL");
                
				
				$_SESSION["USER_ID"] = $user_info["USER_ID"];
				$_SESSION["SAT_SCORE"] = $user_info["SAT_SCORE"];
				$_SESSION["USERNAME"] = $user_info["USERNAME"];

                

            }
            else{
                print("ERROR: USERNAME OR PASSWORD INCORRECT");
            }



        }

    }
    else{

        print("ERROR: NO USERS FOUND.");

    }


    





    // CLOSE CONNECTION TO DATABASE
    mysqli_close($conn);


}



?>




<html>

<head>

    <link rel="stylesheet" href="mainstyle.css">

</head>
<body>
    <header>
        <!--  DISPLAYS LOGIN BUTTON IF NOT LOGGED IN AND LOGOUT BUTTON IF LOGGED IN  -->
        <?php   
        
        if (isset($_SESSION['USERNAME'])){
            print("Logged in as: " . $_SESSION['USERNAME']);
            echo("<button class='logout' id='logoutbtn' onclick='window.location.href=\"logout.php\"'>Log Out</button><br><br><br><hr>");
        }
        else{
            print("Log in to save schools and use checklist!");
            echo("<button class='login' id='loginbtn' onclick='window.location.href=\"login.php\"'>Log In</button><br><br><br><hr>");

        }
        
        
        ?>
    </header>

<br>Hello, Welcome to College-Navi!<br>
Login Below:<br>

<div class="center">
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
  <label for="username">Username:</label><br>
  <input type="text" id="username" name="username" required><br>
  <label for="password">Password:</label><br>
  <input type="password" id="password" name="password" required><br>
  <input type="submit" value="LOG IN">
  <hr>
  <p>Need to create an account? </p><a href="register.php">Register</a>
  <br><a href="index.php">Back to Start</a>

</form>
</div>



</body>

</html>