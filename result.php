

<!--//////////////////    RESULTS PAGE     ///////////////////////-->

<?php

////// Receives and Validates data from search

// NAME
if (isset($_POST["schoolname"])){
    $name = $_POST["schoolname"];
}
else {
    $name = null;
}


// STATE
if (isset($_POST["schoolstate"])){
    $state = $_POST["schoolstate"];
}
else {
    $state = null;
}

if ($state === "null"){

    $state = null;

}


// Demographic markers

if (isset($_POST["hbcu"])){

    $hbcu = $_POST["hbcu"];

}
else{
    $hbcu = null;
}


if (isset($_POST["pbi"])){

    $pbi = $_POST["pbi"];

}
else{
    $pbi = null;
}

if (isset($_POST["annhi"])){

    $annhi = $_POST["annhi"];

}
else{
    $annhi = null;
}

if (isset($_POST["tribal"])){

    $tribal = $_POST["tribal"];

}
else{
    $tribal = null;
}

// SORT
if (isset($_POST["sort"])){
    $sort = $_POST["sort"];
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

$SEARCH = "SELECT name,city,state,url,tuitionfee_in,tuitionfee_out,total_students FROM MAIN_DATA";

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

//Filter by HBCU if selected
if ($tribal != null){

    $SEARCH = $SEARCH . $tribal;

}

// Sort by specific parameter if selected
if ($sort != null){

    $SEARCH = $SEARCH . $sort;

}


// Limit the output of the database to avoid slowing down the page
$SEARCH = $SEARCH . " LIMIT 250";


//print query statement for testing
echo("<h3>QUERY:". $SEARCH ." </h3>");

//// Send query to database and store in result
$RESULT = mysqli_query($conn,$SEARCH);

?>


<!-- 
    // load checklist methods, to create a button to add to checklist  
    // in the future add functionliaty to highlight colleges that are already added
-->
<html>
    <head>
        <title>College-Navi</title>
        <script src = "methodsChecklist.js"> </script>
    </head>

<body>
    <!-- DISPLAY RESULTS FROM DATABASE IN A TABLE  -->
    <?php

    // on click return back to index.php/checklist (for now)
    echo '<button onclick="window.location.href=\'index.php\';">Back to Checklist</button>';

    echo("<table>");
    echo("<tr>");
    echo("<th>Name</th>");
    echo("<th>City</th>");
    echo("<th>State</th>");
    echo("<th>URL</th>");
    echo("<th>In State Tuition</th>");
    echo("<th>Out of State Tuition</th>");
    echo("<th>Total # of students</th>");
    echo("<th>Action</th>");
    echo("</tr>");

    if ($RESULT->num_rows > 0) {
        while($row = $RESULT->fetch_assoc()) {
            $url = $row["url"];

            echo("<tr>");
            echo("<td>" . $row["name"] . "</td>");
            echo("<td>" . $row["city"] . "</td>");
            echo("<td>" . $row["state"] . "</td>");
            echo("<td><a href='http://$url'>$url</a></td>");
            echo("<td>" . $row["tuitionfee_in"] . "</td>");
            echo("<td>" . $row["tuitionfee_out"] . "</td>");
            echo("<td>" . $row["total_students"] . "</td>");

            // add button to end of row that passes in formatted: (name, city, state) to addToChecklist.
            echo("<td><button onclick='addToChecklist(\"" . $row["name"] . " - " . $row["city"] . ", " . $row["state"] . "\")'>Add to Checklist</button></td>");
            
            echo("</tr>");
        }
    }

    echo("</table>");

    $conn->close();
    ?>
</body>

<footer>
    <hr>
    <p>All data used is provided by <a href="https://collegescorecard.ed.gov/data">College Scorecard.</a></p>
    <p>Data last updated: 2022</p>
</footer>

</html>