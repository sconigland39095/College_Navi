<?php session_start(); ?>

<html>
<head>
    <title>College-Navi</title>
    <link rel="stylesheet" href="mainstyle.css">
    <script src = "methodsChecklist.js"> </script>
    
    <!--<script>
        function over(x){
            x.style.backgroundColor = "lightgray";
            x.style.cursor = "pointer";
        }
        function out(x){
            x.style.backgroundColor = "white";

        }
    </script>-->

</head>
<body>

    <header>
        <!-- https://www.youtube.com/watch?v=-wwzb42wkME -->
        <?php
            if (isset($_SESSION['USERNAME'])){
                $menu = array("checklist.php"=>"Application Checklist", "search.php"=>"College Search", "account.php" => "Account");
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


<script src="searchCompare.js"></script>

<style>
    td {text-align: center;}
</style>

<?php
    //for re-retrieving data from database
    $dbservername = "localhost";
    $dbusername = "root";
    $dbpassword = "";

    $conn = new mysqli($dbservername, $dbusername, $dbpassword);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "USE COLLEGE_DATA";
    $result = mysqli_query($conn,$sql);

    $SEARCH = "SELECT id,name,city,state,url,tuitionfee_in,tuitionfee_out,total_students,sat_avg,adm_rate FROM MAIN_DATA";
    $RESULT = mysqli_query($conn,$SEARCH);

    //search database for schools sent by cookies
    $schools = array_fill(0, 5, array_fill(0, 6, "testText"));
    $index = 0;
    if ($RESULT->num_rows > 0) {
        while($row = $RESULT->fetch_assoc()) {
            $name = $row["name"];
            $tempName = str_replace(" ", "_", $name);
            $schoolid = $row["id"];
            if (isset($_COOKIE[$tempName]) and $_COOKIE[$tempName] == $schoolid and $index < 5) {
                $schools[$index][0] = $name;
                $schools[$index][1] = $row["state"];
                $schools[$index][2] = $row["city"];
                $schools[$index][3] = $row["tuitionfee_in"];
                $schools[$index][4] = $row["tuitionfee_out"];
                $schools[$index][5] = $row["total_students"];
                $schools[$index][6] = $row["sat_avg"];
                $schools[$index][7] = $row["adm_rate"];
                $index = $index + 1;
            }
        }
    }


    //modify width of boxes based on number of schools being compared
    if ($index == 2) {
        echo("<style>.rightCompare{width: 42%}</style>");
    }
    else if ($index == 3) {
        echo("<style>.rightCompare{width: 28%}</style>");
    }
    else if ($index == 4) {
        echo("<style>.rightCompare{width: 20.9%}</style>");
    }
    else if ($index == 5) {
        echo("<style>.rightCompare{width: 16.5%;margin-left: 5px}</style>");
    }

    echo('<button style="float: left; margin-top: 20px; margin-right: 50px;" onclick="history.back()">Back to Results</button>');
    //echo('<button style="float: left; margin-top: 20px; margin-right: 50px;" onclick="window.location.href=\'result.php\'">Back to Results</button>');
    echo('<h3>Comparing ' . $index . ' Schools...</h3>');
    echo('<hr>');
    echo('<p class="p3">Disclaimer: If a section is blank or reading "N/A," then the respective data just isn\'t available for the college</p>');
    //echo('<br><br>');
?>

<div class="leftCompare">
<br>
<b>
Name:
<br><br><br><br>
State:
<br><br><br><br>
City:
<br><br><br><br>
In State Tuition:
<br><br><br>
Out of State Tuition:
<br><br><br>
Total # of Students:
<br><br><br>
Average SAT Score:
<br><br><br><br>
Admission Rate:
</b>
</div>

<?php
    //print data from each school in it's own column
    $colnum = 0;
    while ($colnum < $index) {
        echo("<div class='rightCompare'>");
        $rownum = 0;
        echo("<br>");
        while ($rownum < 8) {

            //prints using number_format and includes dollar sign when printing tuition rates [also added one more <br> to line up better]
            //checks to make sure values are set, otherwise prints N/A
            if($rownum == 3 or $rownum == 4){
                if(isset($schools[$colnum][$rownum])){
                    echo("$" . number_format($schools[$colnum][$rownum]) . "<br><br><br><br>");
                }
                else{
                    echo("[N/A]<br><br><br><br>");
                }
                
            }
            else if ($rownum <= 2){
                echo($schools[$colnum][$rownum] . "<br><br><br><br>");
            }
            else if ($rownum == 7){
                if(isset($schools[$colnum][$rownum])){
                    echo(($schools[$colnum][$rownum]*100) . "%<br><br><br><br>");
                }
                else{
                    echo("[N/A]<br><br><br><br>");
                }
            }
            else{
                if(isset($schools[$colnum][$rownum])){
                    echo($schools[$colnum][$rownum] . "<br><br><br><br>");
                }
                else{
                    echo("[N/A]<br><br><br><br>");
                }
                
            }

            $rownum = $rownum + 1;

        }
        echo("</div>");
        $colnum = $colnum + 1;
    }
    echo("</div>");
?>
</body>

<footer>
    <br><br>
    <br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
    <hr>
    <p>All data used is provided by <a href="https://collegescorecard.ed.gov/data">College Scorecard.</a></p>
    <p>Data last updated: 2022</p>
</footer>

</html>