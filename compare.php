<?php session_start(); ?>

<html>
<head>
    <title>College-Navi</title>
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
                $menu = array("index.php"=>"College Navi","checklist.php"=>"Application Checklist", "search.php"=>"College Search");
            }
            else {
                $menu = array("index.php"=>"College Navi", "search.php"=>"College Search");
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


<?php
$schools = array_fill(0, 5, array_fill(0, 6, ""));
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
            



    
    echo("<table>");
    $rownum = 0;
    while ($rownum < 6) {
        echo("<tr>");
        $colnum = 0;
        while ($colnum <= 5) {
            if ($colnum == 0) {
                if ($rownum == 0) {
                    echo("<td>Name:</td>");
                }
                if ($rownum == 1) {
                    echo("<td>State:</td>");
                }
                if ($rownum == 2) {
                    echo("<td>City:</td>");
                }
                if ($rownum == 3) {
                    echo("<td>In State Tuition:</td>");
                }
                if ($rownum == 4) {
                    echo("<td>Out of State Tuition:</td>");
                }
                if ($rownum == 5) {
                    echo("<td>Total Students:</td>");
                }
            }
            else {
                if ($rownum == 0) {
                    echo("<th>" . $schools[$colnum-1][$rownum] . "</th>");
                }
                else {
                    echo("<td>" . $schools[$colnum-1][$rownum] . "</td>");
                }
            }
            $colnum = $colnum + 1;
        }
        echo("</tr>");
        $rownum = $rownum + 1;
    }
    echo("</table>");
?>

</body>

<footer>
    <hr>
    <p>All data used is provided by <a href="https://collegescorecard.ed.gov/data">College Scorecard.</a></p>
    <p>Data last updated: 2022</p>
</footer>

</html>