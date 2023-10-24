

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
$dbpassword = "password";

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



<html>
<head>
<title>College-Navi</title>


</head>
<body>


<!-- DISPLAY RESULTS FROM DATABASE IN A TABLE  -->
<?php


echo("<table>");

echo("<tr>");
echo("<th>Name</th>");
echo("<th>City</th>");
echo("<th>State</th>");
echo("<th>URL</th>");
echo("<th>In State Tuition</th>");
echo("<th>Out of State Tuition</th>");
echo("<th>Total # of students</th>");
echo("</tr>");

if ($RESULT->num_rows > 0){

    while($row = $RESULT->fetch_assoc()){

        $url = $row["url"];


        echo("<tr>");

        echo("<td>");
        echo($row["name"]);
        echo("</td>");

        echo("<td>");
        echo($row["city"]);
        echo("</td>");

        echo("<td>");
        echo($row["state"]);
        echo("</td>");

        echo("<td>");
        echo("<a href=http://$url>$url</a>");
        echo("</td>");

        echo("<td>");
        echo($row["tuitionfee_in"]);
        echo("</td>");

        echo("<td>");
        echo($row["tuitionfee_out"]);
        echo("</td>");

        echo("<td>");
        echo($row["total_students"]);
        echo("</td>");

        echo("</tr>");


    }

}
else{


}





echo("</table>");

$conn->close();

?>




</body>

</html>