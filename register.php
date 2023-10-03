

<?php

// Registration page to add users to database or return error if user already exists.


// Get values for username and password when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $username = $_POST["username"];
  $password = $_POST["password"];



  print("u: " . $username . " ");
  print("p: " . $password . " ");

  

    
}




// Create and use users database
$sql = "CREATE DATABASE IF NOT EXISTS USERS";
$result = mysqli_query($conn,$sql);

$sql = "USE USERS";
$result = mysqli_query($conn,$sql);


// USER DATA STORED: USER_ID, USERNAME, PASSWORD[HASH?], SAT_SCORE[DEFAULT NULL], 
//FAVORITE SCHOOLS[string of school id's], Application process tracking variable














?>


<html>
<head>

</head>
<body>


<br>Hello, Welcome to College-Navi!<br>
Sign-Up Below:<br>

<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
  <label for="username">Username:</label><br>
  <input type="text" id="username" name="username" required><br>
  <label for="password">Password:</label><br>
  <input type="password" id="password" name="password" required><br>
  <input type="submit" value="LOG IN">
  <hr>


</form>

<a href='index.php'>Return to Login.</a>

</body>
</html>