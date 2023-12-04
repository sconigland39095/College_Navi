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
                $menu = array("checklist.php"=>"Application Checklist", "search.php"=>"College Search");
            }
            // This should never be triggered here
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

    <br><br><br><br>
    <h2 id= mainTitle>College Checklist</h2>

    
    <div id="checklistContainer">
        
        <ul id= mainChecklist>
            <?php
                //sign into database
                $dbservername = "localhost";
                $dbusername = "root";
                $dbpassword = "";
                $dbname = "COLLEGE_DATA";

                $conn = new mysqli($dbservername, $dbusername, $dbpassword, $dbname);
            
                if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
                }

                // check if profile has been configured, ONLY check atm is SAT_SCORE
                $userid = $_SESSION["USER_ID"];
                $sql = "SELECT SAT_SCORE, HAS_COMMONAPP FROM USER_DATA WHERE USER_ID = $userid";
                $result = mysqli_query($conn,$sql);

                // Fetch the result
                $row = mysqli_fetch_assoc($result);

                // if SAT_SCORE is set, make task green
                if (isset($row["SAT_SCORE"])) {
                    echo '<li class="complete">Configure Your Profile</li>';
                } else {
                    echo '<li>Configure Your Profile</li>';
                }  

                // check if user has at least 1 saved school and make task green
                $userid = $_SESSION["USER_ID"];
                $sql = "SELECT SCHOOL_ID FROM SAVED_SCHOOLS WHERE USER_ID = $userid";
                $result = mysqli_query($conn,$sql);
                if ($result->num_rows > 0) {
                    echo '<li class="complete">Search for Colleges</li>';
                }else{
                    echo '<li>Search for Colleges</li>';
                }
                
                // check if the HAS_COMMONAPP flag is set for the user, ideally would happen in account page
                // make green if true
                if (isset($row['HAS_COMMONAPP'])) {
                    echo '<li class="complete">Create a CommonApp</li>';
                } else {
                    echo '<li>Create a CommonApp</li>';
                }  

                mysqli_close($conn);
            ?>
            <li id=schoolChecklist>
                <hr>
                <ul id="checklist"></ul>

                <script src="displayChecklist.js"></script>

                <?php
                    // sign into db
                    $dbservername = "localhost";
                    $dbusername = "root";
                    $dbpassword = "";
                    $dbname = "COLLEGE_DATA";

                    $conn = new mysqli($dbservername, $dbusername, $dbpassword, $dbname);
                
                    if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                    }

                    $userid = $_SESSION["USER_ID"];

                    // select all saved schools
                    $sql = "SELECT * FROM SAVED_SCHOOLS WHERE USER_ID = $userid";
                    $result = mysqli_query($conn,$sql);
                    $total= 0;
                    $completed= 0;

                    // loop through them
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            // get the ID and isApplied flag
                            $schoolID = $row['SCHOOL_ID'];
                            $applied = $row['IS_APPLIED'];
                            
                            // count each completed and total school
                            $total++;
                            if ($applied === "1"){
                                $completed++;
                            }

                            // for each school retreive the name and url of the school
                            $sql = "SELECT name, url FROM MAIN_DATA WHERE id = $schoolID";
                            $schoolInfo = mysqli_query($conn,$sql);
                            if ($schoolInfo->num_rows > 0) {
                                while($college = $schoolInfo->fetch_assoc()) {
                                    // call the javascript function with these values to display to screen
                                    echo "<script>displayCollege('" . $college['name'] . "','" . $college['url']. "','" . $applied. "','" . $schoolID. "');</script>";
                                    
                                    // create first hidden form for updating the IS_APPLIED value
                                    echo("<form id='$schoolID' action='updateApplied.php' method='get'>");
                                    echo("<input type='hidden' id='schoolnum' name='schoolnum' value='$schoolID'>");
                                    echo("<input type='hidden' id='userid' name='userid' value='$userid'>");
                                    echo("</form>");
                                    
                                    // create second hidden from for removing the selected school from SAVED_SCHOOLS
                                    echo("<form id='$schoolID-remove' action='removeSchool.php' method='get'>");
                                    echo("<input type='hidden' id='schoolnum-remove' name='schoolnum2' value='$schoolID'>");
                                    echo("<input type='hidden' id='userid-remove' name='userid2' value='$userid'>");
                                    echo("</form>");

                                    // create both buttons
                                    echo "<script>";
                                    echo "var chartContainer = document.getElementById('chartContainer-$schoolID');";
                                    
                                    // create complete Button
                                    echo "var completeButton = document.createElement('button');";
                                    echo "completeButton.textContent = 'Complete';";
                                    echo "completeButton.onclick = function () {";
                                    echo "    document.getElementById('$schoolID').submit();";
                                    echo "};";
                                    echo "chartContainer.appendChild(completeButton);";
                                
                                    // create remove Button
                                    echo "var removeButton = document.createElement('button');";
                                    echo "removeButton.id = 'remove-button';";
                                    echo "removeButton.textContent = 'Remove';";
                                    echo "removeButton.onclick = function () {";
                                    echo "    document.getElementById('$schoolID-remove').submit();";
                                    echo "};";
                                    echo "chartContainer.appendChild(removeButton);";
                                    echo "</script>";
                                }
                            }

                        }
                    }
                    mysqli_close($conn);

                    // After tallying up the completed/total add message to the School Checklist section
                    echo "<script>displayProgress($completed, $total)</script>";
                ?>
                

            </li>
        </ul>
    </div>

</body>
</html>
