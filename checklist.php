<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College-Checklist</title>
    <link rel="stylesheet" type="text/css" href="checklistStyles.css">
    <!--<link rel="stylesheet" href="mainstyle.css">-->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <header>
        <!-- https://www.youtube.com/watch?v=-wwzb42wkME -->
        <?php
            $menu = array("index.php"=>"College Navi","checklist.php"=>"Application Checklist", "search.php"=>"College Search");
        ?>
        <div class="navbar">
        <!-- <img src='Images/College Navi Logo - Standard.png'> -->
        <img class="imgLogo" src='Images/College Navi Logo 75x75.png'>
        <?php
            foreach($menu as $key => $val) {
                echo("<a onclick='window.location.href = \"$key\"'>$val</a>");
            }
            
            // DISPLAYS LOGIN BUTTON IF NOT LOGGED IN AND LOGOUT BUTTON IF LOGGED IN
            if (isset($_SESSION['USERNAME'])){
                print("Logged in as: " . $_SESSION['USERNAME']);
                echo("<button class='logout' id='logoutbtn' onclick='window.location.href=\"logout.php\"'>Log Out</button>");
            }
            else{
                print("Log in to save schools and use checklist!");
                echo("<button class='login' id='loginbtn' onclick='window.location.href=\"login.php\"'>Log In</button>");
    
            }
        ?>
        </div>
    </header>

    <button onclick="window.location.href='search.php'">Return to search</button>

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
