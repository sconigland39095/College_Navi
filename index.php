<!--This is the start Page-->
<!--Website: http://localhost/College-Navi/index.php -->
<!--to update style: if you put that into your browser, 
go there, hold control, push F5, do you see the old file or the new one?-->
<!--Color Scheme: Calm Colors ~ Blue (#025999), Mint Green (#5fe88d), Grey (#6e7175)-->
<?php
session_start();
  

?>

<html>
	
	<head>
		<title>College-Navi-Start</title>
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
	
	<!-- https://www.geeksforgeeks.org/how-to-call-php-function-on-the-click-of-a-button/ -->
	<body style="text-align:center;"> 
	<h1 style="text-align: center">Welcome to College Navi!</h1>
    <img src='Images/College Navi Name - Standard.png'>

    <br>

	<!--<button class="center" onclick="window.location.href = 'login.php' ">Log In/Register</button>-->
	<button class="startButton" onclick="window.location.href = 'login.php' ">Log In/Register</button>
    
	<!--<button class="center" onclick="window.location.href = 'search.php' ">Begin College Search</button>-->
	<button class="startButton" onclick="window.location.href = 'search.php' ">Begin College Search</button>
	
</body>

<footer>
	<!-- <footer style="text-align:left;"> -->

    <!-- Line below == a white line -->
	<hr>
    <p>All data used is provided by <a href="https://collegescorecard.ed.gov/data">College Scorecard.</a></p>
    <p>Data last updated: 2022</p>
</footer>  
  
</html>