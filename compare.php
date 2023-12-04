<?php session_start(); ?>

<html>
<head>
    <title>College-Navi</title>
    <link rel="stylesheet" href="mainstyle.css">
    <script src = "methodsChecklist.js"> </script>
    
    <script>

        function over(x){
            x.style.backgroundColor = "lightgray";
            x.style.cursor = "pointer";
        }
        function out(x){
            x.style.backgroundColor = "white";

        }

    </script>

</head>
<body>

    <header>
        <!-- https://www.youtube.com/watch?v=-wwzb42wkME -->
        <?php
            if (isset($_SESSION['USERNAME'])){
                $menu = array("checklist.php"=>"Application Checklist", "search.php"=>"College Search");
            }
            else {
                $menu = array("search.php"=>"College Search");
            }
        ?>
        <div class="navbar">
        <<a class="imgLogo" href="index.php" img src='Images/College Navi Logo 75x75.png'></a>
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


<style>
    td {text-align: center;}
</style>

<div class="leftCompare">
<br>
<b>Name:
<br><br><br><br>
State:
<br><br><br><br>
City:
<br><br><br><br>
In State Tuition:
<br><br><br><br>
Out of State Tuition:
<br><br><br><br>
Total # of Students:</b>
</div>


<?php
    //array to be filled with data from schools chosen for comparing
    $schools = array_fill(0, 5, array_fill(0, 6, "testText"));
    $counter = 1;
    $index = 0;
    while ($counter <= 100) {
        $line = "comp" . $counter;
        if (isset($_POST[$line]) && $index < 5) {
            $schools[$index][0] = $_POST[$line];
            $index = $index + 1;
        }
        $counter = $counter + 1;
    }

    //for re-retrieving data from database
    /*
    $dbservername = "localhost";
    $dbusername = "root";
    $dbpassword = "";

    $conn = new mysqli($dbservername, $dbusername, $dbpassword);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "USE COLLEGE_DATA";
    $result = mysqli_query($conn,$sql);

    $line = "SELECT id,name,city,state,url,tuitionfee_in,tuitionfee_out,total_students FROM MAIN_DATA";
    */

    //modify width of boxes based on number of schools being compared
    //$index = 3;
    if ($index == 2) {
        echo("<style>.rightCompare{width: 42%}</style>");
    }
    else if ($index == 3) {
        echo("<style>.rightCompare{width: 28%}</style>");
    }
    else if ($index == 4) {
        echo("<style>.rightCompare{width: 21%}</style>");
    }
    else if ($index == 5) {
        echo("<style>.rightCompare{width: 17%}</style>");
    }

    
    //print data from each school in it's own column
    //echo("<table>");
    $colnum = 0;
    while ($colnum < $index) {
        echo("<div class='rightCompare'>");
        //echo("<tr>");
        $rownum = 0;
        echo("<br>");
        while ($rownum < 6) {
            echo($schools[$colnum][$rownum] . "<br><br><br><br>");
            $rownum = $rownum + 1;
        }
        //echo("</tr>");
        echo("</div>");
        $colnum = $colnum + 1;
    }
    //echo("</table>");
    echo("</div>");
?>
</body>

<footer>
    <hr>
    <p>All data used is provided by <a href="https://collegescorecard.ed.gov/data">College Scorecard.</a></p>
    <p>Data last updated: 2022</p>
</footer>

</html>