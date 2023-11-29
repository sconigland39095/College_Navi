<!--This is the start Page-->
<!--Website: http://localhost/College-Navi/index.php -->
<!--Color Scheme: Calm Colors ~ Blue (#025999), Mint Green (#5fe88d), Grey (#6e7175)-->

<?php session_start(); ?>

<html>
	<head>
		<title>College-Navi-Start</title>
		<link rel="stylesheet" href="mainstyle.css">

	</head>
	
<body>

	<?php
		if(isset($_COOKIE["kill"])) {
			if($_COOKIE["kill"] == true) {
				session_destroy();
			}	
		}
		
		if(isset($_SESSION["SAT_DATA"])) {
			print($_SESSION["SAT_DATA"]);
		}
		
		else {
			print("Nobody currently logged in");
			
		}
	?>
	
	<h1 style="text-align: center">Welcome to College Navi!</h1>

	
	<button class="center" onclick="window.location.href = 'login.php' ">Log In/Register</button>
	
	<br>

	<button class="center" onclick="window.location.href = 'search.php' ">Begin College Search</button>

	
</body>

<footer>
    <hr>
    <p>All data used is provided by <a href="https://collegescorecard.ed.gov/data">College Scorecard.</a></p>
    <p>Data last updated: 2022</p>
</footer>  
  
</html>