

<!--//////////////////    RESULTS PAGE     ///////////////////////-->

<?php

session_start();

////// Receives and Validates data from search

// NAME
if (isset($_GET["schoolname"])){
    $name = $_GET["schoolname"];
}
else {
    $name = null;
}


// STATE
if (isset($_GET["schoolstate"])){
    $state = $_GET["schoolstate"];
}
else {
    $state = null;
}

if ($state === "null"){

    $state = null;

}


// Demographic markers

if (isset($_GET["hbcu"])){

    $hbcu = $_GET["hbcu"];

}
else{
    $hbcu = null;
}


if (isset($_GET["pbi"])){

    $pbi = $_GET["pbi"];

}
else{
    $pbi = null;
}

if (isset($_GET["annhi"])){

    $annhi = $_GET["annhi"];

}
else{
    $annhi = null;
}

if (isset($_GET["tribal"])){

    $tribal = $_GET["tribal"];

}
else{
    $tribal = null;
}

if (isset($_GET["aanapii"])){

    $aanapii = $_GET["aanapii"];

}
else{
    $aanapii = null;
}

if (isset($_GET["hsi"])){

    $hsi = $_GET["hsi"];

}
else{
    $hsi = null;
}

if (isset($_GET["nanti"])){

    $nanti = $_GET["nanti"];

}
else{
    $nanti = null;
}

if (isset($_GET["men_only"])){

    $men_only = $_GET["men_only"];

}
else{
    $men_only = null;
}

if (isset($_GET["women_only"])){

    $women_only = $_GET["women_only"];

}
else{
    $women_only = null;
}



//highest degree filter
if (isset($_GET["highest_deg"])){

    $highest_deg = $_GET["highest_deg"];

}
else{
    $highest_deg = null;
}


//SAT SCORE FILTER
if (isset($_GET["satmin"])){

    $satmin = $_GET["satmin"];

}
else{
    $satmin = null;
}

if (isset($_GET["satmax"])){

    $satmax = $_GET["satmax"];

}
else{
    $satmax = null;
}


//TUITION RANGE FILTER

if (isset($_GET["tuitionstate"])){

    $tuitionstate = $_GET["tuitionstate"];

}
else{
    $tuitionstate = null;
}

if (isset($_GET["tuitionmin"])){

    $tuitionmin = $_GET["tuitionmin"];

}
else{
    $tuitionmin = null;
}

if (isset($_GET["tuitionmax"])){

    $tuitionmax = $_GET["tuitionmax"];

}
else{
    $tuitionmax = null;
}




// SORT
if (isset($_GET["sort"])){
    $sort = $_GET["sort"];
}
else {
    $sort = null;
}


if ($sort === "null"){

    $sort = null;

}


/////// Connect to database ////////////////////////


$dbservername = "localhost";
$dbusername = "root";
$dbpassword = "";

$conn = new mysqli($dbservername, $dbusername, $dbpassword);

if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}

$sql = "USE COLLEGE_DATA";
$result = mysqli_query($conn,$sql);


/////////// Formats and creates query to be sent to dataabase  ////////////////////////////////////////////////////////////

$SEARCH = "SELECT id,name,city,state,url,tuitionfee_in,tuitionfee_out,total_students FROM MAIN_DATA";

// Set regular expression for name to match all names if no name is given in the search
if ($name == null){
    $SEARCH = $SEARCH . " WHERE name LIKE '%'";
}
else{
    // Otherwise, Filter schools by name using regular expression
    $SEARCH = $SEARCH . " WHERE name REGEXP '$name'";
}


// Filter by state if a state was selected
if ($state != null){

    $SEARCH = $SEARCH . " AND state = '$state'";

}

//Filter by HBCU if selected
if ($hbcu != null){

    $SEARCH = $SEARCH . $hbcu;

}

//Filter by PBI if selected
if ($pbi != null){

    $SEARCH = $SEARCH . $pbi;

}

//Filter by ANNHI if selected
if ($annhi != null){

    $SEARCH = $SEARCH . $annhi;

}

//Filter by TRIBAL if selected
if ($tribal != null){

    $SEARCH = $SEARCH . $tribal;

}

//Filter by AANAPII if selected
if ($aanapii != null){

    $SEARCH = $SEARCH . $aanapii;

}

//Filter by HSI if selected
if ($hsi != null){

    $SEARCH = $SEARCH . $hsi;

}

//Filter by NANTI if selected
if ($nanti != null){

    $SEARCH = $SEARCH . $nanti;

}

//Filter by MEN_ONLY if selected
if ($men_only != null){

    $SEARCH = $SEARCH . $men_only;

}

//Filter by WOMEN_ONLY if selected
if ($women_only != null){

    $SEARCH = $SEARCH . $women_only;

}


//Filter by HIGHEST_DEG if selected
if ($highest_deg != null){

    $SEARCH = $SEARCH . $highest_deg;

}


//SAT RANGE FILTER
if ($satmin != null){

    $SEARCH = $SEARCH . " AND SAT_AVG >= $satmin";

}

if ($satmax != null){

    $SEARCH = $SEARCH . " AND SAT_AVG <= $satmax";

}



//TUITION FILTER

if ($tuitionmin != null or $tuitionmax != null){
    
    if ($tuitionmin == null){

        $SEARCH = $SEARCH . $tuitionstate . " <= $tuitionmax";

    }
    else if ($tuitionmax == null){

        $SEARCH = $SEARCH . $tuitionstate . " >= $tuitionmin";


    }
    else{

        $SEARCH = $SEARCH . $tuitionstate . " >= $tuitionmin" . $tuitionstate . " <= $tuitionmax";


    }


}



// Sort by specific parameter if selected
if ($sort != null){

    $SEARCH = $SEARCH . $sort;

}


// Limit the output of the database to avoid slowing down the page
//$SEARCH = $SEARCH . " LIMIT 500";


//print query statement for testing
//echo("<h3>QUERY:". $SEARCH ." </h3>");

//// Send query to database and store in result
$RESULT = mysqli_query($conn,$SEARCH);

?>


<html>
    <head>
        <title>College-Navi</title>
        <link rel="stylesheet" href="mainstyle.css">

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


    <!-- DISPLAY RESULTS FROM DATABASE IN A TABLE  -->
    <body style="overflow: hidden;">
    <style>
        td {text-align: center;}
    </style>

    <script src="searchCompare.js"></script>
    <script>
        var theCookies = document.cookie.split(';');
        for (var i = 1; i <= theCookies.length; i++) {
            var name = theCookies[i-1];
            var temp = name.split('=')[0];
            if(temp != 'PHPSESSID'){
                document.cookie = name + "=; expires=" + new Date + ";path=/";
            }
            
        }
    </script>

    <button style="float: left; margin-top: 20px; margin-right: 50px;" onclick="history.back()">Back to Search</button>

    <?php
    $result_num = $RESULT->num_rows;

    echo("<br><br><br><br><br>");
    if ($result_num < 500){
        //echo("Showing " . $result_num . " results.");
        echo("<p class='p1'> Showing $result_num results.</p>");
    }
    else{
        //echo("Showing Top 500 of " . $result_num . " results.");
        echo("<p class='p1'> Showing Top 500 of  $result_num results.</p>");
        
    }


    echo("<div class='largeWhiteBox2'>");
    echo("<table>");
    echo("<tr>");
    echo("<th>Name</th>");
    echo("<th>Location</th>");
    echo("<th>URL</th>");
    echo("<th>In State Tuition</th>");
    echo("<th>Out of State Tuition</th>");
    echo("<th>Total # of students</th>");
    echo("<th>Action</th>");
    echo("<th><button name='compSubmit' id='compSubmit' onclick=''>Select Schools</button></th>");
    echo("</tr>");

    if ($RESULT->num_rows > 0) {
        $index = 0;
        while($row = $RESULT->fetch_assoc() and $index < 500) {

            $url = $row["url"];

            $schoolid = $row["id"];

            
            // Creates invisible form for each school named after their ID number and containing an input field with their id number
            echo("<form id='$schoolid' action='info.php' method='get'>");
            echo("<input type='hidden' id='schoolnum' name='schoolnum' value='$schoolid'>");
            echo("</form>");

            echo("<tr>");
            // Sets basic events for mouseover and mouseout (defined in script above), Submits hiddern form containing school number to info.php when clicked
            echo("<td class='resultButton' onclick='document.getElementById($schoolid).submit()'>" . $row["name"] . "</td>");
            echo("<td>" . $row["city"] . ", " . $row["state"] . "</td>");
            echo("<td><a href='http://$url'>$url</a></td>");
            echo("<td>" . $row["tuitionfee_in"] . "</td>");
            echo("<td>" . $row["tuitionfee_out"] . "</td>");
            echo("<td>" . $row["total_students"] . "</td>");

            // create hidden form for adding schools to SAVED_SCHOOLS
            if (isset( $_SESSION["USER_ID"])){
                $userid = $_SESSION["USER_ID"];


                echo("<form id='$schoolid-add' action='addSchool.php' method='get'>");
                echo("<input type='hidden' id='schoolnum-add' name='schoolnumADD' value='$schoolid'>");


                echo("<input type='hidden' id='userid-add' name='useridADD' value='$userid'>");
                echo("</form>");
                
                // check if the school has been added            
                $sqlCheck = "SELECT * FROM SAVED_SCHOOLS WHERE USER_ID = $userid AND SCHOOL_ID = $schoolid";
                $resultCheck = mysqli_query($conn, $sqlCheck);


                if ($resultCheck->num_rows === 0) {
                    echo "<td><button id='addToChecklistBtn-$schoolid' onclick='addToChecklist($schoolid, $userid)'>Add to Checklist</button></td>";
                }else{
                    echo "<td><button id='addToChecklistBtn-$schoolid' class= 'added' onclick='addToChecklist($schoolid, $userid)'>Add to Checklist</button></td>";
                }


            }else{
                if ($index == 0){
                    echo("<td>Login to use Checklist</td>");
                }
                else{
                    echo("<td></td>");
                }

            }
            
            
            

            //checkbox to save compare cookies
            $name = $row["name"];
            echo("<td><input type='checkbox' name='setComp' onclick=\"setComp('$name', '$schoolid', this)\"></input></td>");

            echo("</tr>");

            $index++;

        }
    }

    echo("</table>");

    //uncheck all checkboxes
    echo("<script>
        var checks = document.getElementsByTagName('input');
        for (var check of checks) {
            const name = check.getAttribute('name');
            if (name == 'setComp') {
                check.checked = false;
            }
        }
    </script>");

    $conn->close();
    echo("</div>");
    ?>

</body>

<script>
    function addToChecklist(schoolId, userId) {
        // AJAX request using fetch
        fetch('addSchool.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'schoolId=' + schoolId + '&userId=' + userId,
        })
        .then(response => response.json())
        .then(data => {
            // update the button, make green
            updateButtonStyle(data.status, schoolId);
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    function updateButtonStyle(status, schoolId) {
        const addButton = document.getElementById('addToChecklistBtn-' + schoolId);

        if (status === 'added') {
            //make green 
            addButton.classList.toggle('added');
            addButton.disabled = true;
        }
    }
</script>


<footer>
    <br><br>
    <hr>
    <p>All data used is provided by <a href="https://collegescorecard.ed.gov/data">College Scorecard.</a> Data last updated: 2022</p>
</footer>

</html>

