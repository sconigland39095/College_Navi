

<?php
session_start();

// Registration page to add users to database or return error if user already exists.

//connects to database
$dbservername = "localhost";
$dbusername = "root";
$dbpassword = "";

$conn = new mysqli($dbservername, $dbusername, $dbpassword);

if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}


// Create user_data table if it does not exist, and use it
$sql = "USE COLLEGE_DATA";
$result = mysqli_query($conn,$sql);

$sql = "CREATE TABLE IF NOT EXISTS USER_DATA(

  USER_ID INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  USERNAME VARCHAR(20) UNIQUE NOT NULL,
  P_HASH VARCHAR(256) NOT NULL,
  SAT_SCORE INT DEFAULT NULL

  
)";
//add any other single attribute data for each user here (email, progress, etc.)


$result = mysqli_query($conn,$sql);

//Create saved_schools table if it does not exist 

$sql = "CREATE TABLE IF NOT EXISTS SAVED_SCHOOLS(

  USER_ID INT NOT NULL,
  SCHOOL_ID INT NOT NULL,
  FOREIGN KEY (USER_ID) REFERENCES USER_DATA(USER_ID),
  FOREIGN KEY (SCHOOL_ID) REFERENCES MAIN_DATA(ID),
  PRIMARY KEY (USER_ID,SCHOOL_ID)

)";

$result = mysqli_query($conn,$sql);

mysqli_close($conn);



function addUser($username,$hash){

  $dbservername = "localhost";
  $dbusername = "root";
  $dbpassword = "";

  $conn = new mysqli($dbservername, $dbusername, $dbpassword);

  if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
  }

  $sql = "USE COLLEGE_DATA";
  $result = mysqli_query($conn,$sql);


  // Add new user into user_data table

  $sql = "SELECT * FROM USER_DATA WHERE USERNAME = '$username'";
  $result = mysqli_query($conn,$sql);

  if ($result->num_rows == 0){

    $sql = "INSERT INTO USER_DATA (USER_ID,USERNAME,P_HASH,SAT_SCORE) VALUES (DEFAULT,'$username','$hash',NULL)";

    $result = mysqli_query($conn,$sql);


    if ($result == TRUE){
      print("<br>User Created Successfully! <a href='login.php'>Click here to Login.</a><br>");
    }
    else{
      print("ERROR OCCURED, Please try again.");
    }

  }
  else{
    print("ERROR: USERNAME TAKEN.\n");
  }


  mysqli_close($conn);

}



// runs addUser function to append new user to database when register button is pressed
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $username = $_POST["username"];
  $password = $_POST["password"];

  // Calculate hash for password to be stored
  $hash = password_hash($password, PASSWORD_DEFAULT);

  addUser($username,$hash);
    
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
Sign-Up Below:<br>

<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
  <label for="username">Username:</label><br>
  <input type="text" id="username" name="username" required><br>
  <label for="password">Password:</label><br>
  <input type="password" id="password" name="password" required><br>
  <input type="submit" value="Register">
  <hr>


</form>

<a href='login.php'>Return to Login.</a>

</body>
</html>