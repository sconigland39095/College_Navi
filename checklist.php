<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College-Checklist</title>
    <link rel="stylesheet" href="checklistStyles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <header>
        <!-- https://www.youtube.com/watch?v=-wwzb42wkME -->
        <?php
            if (isset($_SESSION['USERNAME'])){
                $menu = array("index.php"=>"College Navi","checklist.php"=>"Application Checklist", "search.php"=>"College Search");
            }
            // This should never be triggered here
            else {
                $menu = array("index.php"=>"College Navi", "search.php"=>"College Search");
            }
        ?>
        <div class="navbar">
        <a class="imgLogo" href="index.php" img src='Images/College Navi Logo 75x75.png'></a>
        <?php
            foreach($menu as $key => $val) {
                echo("<a onclick='window.location.href = \"$key\"'>$val</a>");
            }
            
            // DISPLAYS LOGIN BUTTON IF NOT LOGGED IN AND LOGOUT BUTTON IF LOGGED IN
            $user = "USERNAME";
            if (isset($_SESSION['USERNAME'])){
                //print("Logged in as: " . $_SESSION['USERNAME']);
                echo("<button class='logout' id='logoutbtn' onclick='window.location.href=\"logout.php\"'>Log Out</button>");
                echo("<p class=\"p2\">Logged in as:<br> <b>$_SESSION[$user]</b></p>");
            }
            else{
                echo("<button class='login' id='loginbtn' onclick='window.location.href=\"login.php\"'>Log In</button>");
                echo("<p class='p2'>Log In to <b>Save Schools</b> and<br> Use the <b>Application Checklist</b></p>");
            }
        ?>
        </div>
    </header>

    <br><br><br>
    <h2>College Checklist</h2>
    
    <div id="checklistContainer">
        
        <!-- 
        Will need to create another js file that creates the main checklist
        for now, its manually implemented. 
        -->
        <ul id= mainChecklist>
            <li>task 1</li>
            
            <li>College List <hr>
                <ul id="checklist"></ul>
            </li>
            
            <li>task 2</li>
            <li>task 3</li>
        </ul>
    </div>
    
    <script src="methodsChecklist.js"></script>
    <script src="displayChecklist.js"></script>
</body>
</html>
