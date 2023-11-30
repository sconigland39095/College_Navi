<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College-Checklist</title>
    <link rel="stylesheet" type="text/css" href="checklistStyles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
