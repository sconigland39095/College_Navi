<?php
    session_start();
    $userid = $_SESSION["USER_ID"];

    // Assuming you already have a database connection
    $dbservername = "localhost";
    $dbusername = "root";
    $dbpassword = "";
    $dbname = "COLLEGE_DATA";

    $conn = new mysqli($dbservername, $dbusername, $dbpassword, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT * FROM USER_DATA WHERE USER_ID = $userid";
    $result = mysqli_query($conn, $sql);

    // Fetch the result
    $row = mysqli_fetch_assoc($result);

    $currentSatScore = $row['SAT_SCORE'];
    $currentGPA = $row["GPA"];
    $currentState = $row["STATE"];
    $isCommonApp = $row["HAS_COMMONAPP"];
    echo '<script>var currentSatScore = ' . json_encode($currentSatScore) . ';</script>';
    echo '<script>var currentGPA = ' . json_encode($currentGPA) . ';</script>';
    echo '<script>var currentState = ' . json_encode($currentState) . ';</script>';
    echo '<script>var isCommonApp = ' . json_encode($isCommonApp) . ';</script>';
?>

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
                $menu = array("checklist.php"=>"Application Checklist", "search.php"=>"College Search", "account.php" => "Account");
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
                if ($row["SAT_SCORE"]) {
                    echo '<li id="profileCheck" class="complete">Configure Your Profile</li>';
                } else {
                    echo '<li id="profileCheck">Configure Your Profile</li>';
                }

                // check if user has at least 1 saved school and make task green
                $userid = $_SESSION["USER_ID"];
                $sql = "SELECT SCHOOL_ID FROM SAVED_SCHOOLS WHERE USER_ID = $userid";
                $result = mysqli_query($conn,$sql);
                if ($result->num_rows > 0) {
                    echo '<li id= "savedSchoolCheck" class="complete">Search for Colleges</li>';
                }else{
                    echo '<li id= "savedSchoolCheck">Search for Colleges</li>';
                }
                
                // check if the HAS_COMMONAPP flag is set for the user, ideally would happen in account page
                // make green if true
                if ($row['HAS_COMMONAPP'] == true) {
                    echo '<li id="commonAppCheck" class="complete">Create a <a href= "https://www.commonapp.org/">CommonApp</a></li>';
                } else {
                    echo '<li id="commonAppCheck">Create a <a href= "https://www.commonapp.org/">CommonApp</a></li>';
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
                                    $collegeName = $college['name'];

                                    echo "<script>";
                                    echo "var chartContainer = document.getElementById('chartContainer-$schoolID');";
                                                                        
                                    // create complete Button
                                    echo "var completeButton = document.createElement('button');";
                                    echo "completeButton.textContent = 'Complete';";
                                    echo "completeButton.onclick = function () {";
                                    echo "    submitAction('updateApplied.php', '$schoolID');";
                                    echo "};";
                                    echo "chartContainer.appendChild(completeButton);";
                                    
                                    // create remove Button
                                    echo "var removeButton = document.createElement('button');";
                                    echo "removeButton.id = 'remove-button';";
                                    echo "removeButton.textContent = 'Remove';";
                                    echo "removeButton.onclick = function () {";
                                    echo "    submitAction('removeSchool.php', '$schoolID');";
                                    echo "};";
                                    echo "chartContainer.appendChild(removeButton);";
                                    echo "</script>";
                                    
                                }
                            }

                        }
                    }
                    mysqli_close($conn);

                    // after tallying up the completed/total add message to the School Checklist section
                    echo "<script>displayProgress($completed, $total);";
                    echo 'var totalSchools = ' . json_encode($total) . ";";
                    echo 'var completedSchools = ' . json_encode($completed) . ';</script>';
                ?>
                

            </li>
        </ul>

        <div id="tooltip" class="tooltip"></div>
    </div>

    <div id="notificationContainer" class="notification-container"></div>

</body>

<script>
function displayNotification(message, type) {
    var notificationContainer = document.getElementById('notificationContainer');

    // remove the oldest notification if the maximum limit is reached
    if (notificationContainer.children.length >= 3) {
        notificationContainer.removeChild(notificationContainer.firstChild);
    }

    // create a notification element
    var notification = document.createElement('div');
    notification.className = 'notification ' + type;
    notification.innerText = message;

    // append the notification to the container
    notificationContainer.appendChild(notification);

    // display the notification
    notification.style.display = 'block';

    // automatically hide the notification after a delay
    setTimeout(function () {
        notificationContainer.removeChild(notification);
    }, 3000);
}

// define buttons
var tooltip = document.getElementById('tooltip');
var profileCheckButton = document.getElementById('profileCheck');
var savedSchoolCheckButton = document.getElementById('savedSchoolCheck');
var commonAppCheckButton = document.getElementById('commonAppCheck');

// tooltip functions

profileCheckButton.addEventListener('mouseover', function (event) {
    profileCheckButton.addEventListener('mousemove', function (event) {
        var todo = [];
        if (!currentSatScore){
            todo.push("Sat score");
        }
        if (!currentGPA){
            todo.push('GPA');
        }
        if (!currentState){
            todo.push("state of residence"); 
        }
        var text;
        if (currentSatScore && currentGPA && currentState){
            text = "Your Account is all setup!"
        }else{
            text = 'You need to go over to Account and set your: ' + todo.join(', ') + ".";
        }
        showTooltip(event, text);
    });
});

savedSchoolCheckButton.addEventListener('mouseover', function (event) {
    savedSchoolCheckButton.addEventListener('mousemove', function (event) {
        var text;
        if (totalSchools){
            text = "You're setup!"
        }else{
            text = "You need to have at least 1 school in your checklist, navigate to College Search and add one."
        }
        showTooltip(event, text);
    });
});

commonAppCheckButton.addEventListener('mouseover', function (event) {
    commonAppCheckButton.addEventListener('mousemove', function (event) {
        var text;
        if(isCommonApp === '1'){
            text = "You're setup!"
        }else{
            text = "This step is not necessary, but CommonApp allows you to streamline the application process. Once you've made an account head over to Account and check the box."
        }
        showTooltip(event, text);
    });
});

// add the mouseout event listeners for each button
profileCheckButton.addEventListener('mouseout', hideTooltip);
savedSchoolCheckButton.addEventListener('mouseout', hideTooltip);
commonAppCheckButton.addEventListener('mouseout', hideTooltip);

function showTooltip(event, text) {
    tooltip.textContent = text;
    var x = event.clientX + window.pageXOffset + 10;
    var y = event.clientY + window.pageYOffset + 10;
    tooltip.style.left = x + 'px';
    tooltip.style.top = y + 'px';
    tooltip.style.display = 'block';
}

function hideTooltip() {
    tooltip.style.display = 'none';
}

function submitAction(action, schoolID) {
    var userID = <?php echo json_encode($userid); ?>;

    // AJAX request using fetch
    fetch(action, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'userID=' + userID + '&schoolID=' + schoolID,
    })
    .then(response => response.text())
    .then(data => {

        // update the UI based on the action (complete or remove)
        if (action.includes('updateApplied.php')) {
            updateAppliedUI(schoolID, data);
            allDone()
        } else if (action.includes('removeSchool.php')) {
            removeSchoolUI(schoolID, data);
        }
        
    })
    .catch(error => {
        console.error('Error:', error);
    });
}


function updateAppliedUI(schoolID, data) {
    // find the list item and update its class
    var listItem = document.getElementById(`school-${schoolID}`);
    var headerContent = listItem.querySelector('.list-item-header');
    var jsonData = JSON.parse(data);
    
    if (listItem) {
        if(jsonData.isApplied == 1){
            completedSchools++;
        }else{
            completedSchools--;
        }
        
        listItem.classList.toggle('completed');
        headerContent.textContent = `${jsonData.schoolName}, Status: ${jsonData.isApplied == 1 ? 'COMPLETED' : 'INCOMPLETE'}`;
        displayProgress(completedSchools, totalSchools);
    }
}


function removeSchoolUI(schoolID, data) {
    // remove the list item from the checklist
    var listItem = document.getElementById(`school-${schoolID}`);
    var jsonData = JSON.parse(data);

    if (listItem) {
        listItem.remove();
    }

    totalSchools--;

    if(jsonData.isApplied == 1){
        completedSchools--;
    }

    displayProgress(completedSchools, totalSchools);
    if (totalSchools == 0){
        savedSchoolCheckButton.classList.toggle('complete');
    }

    displayNotification(`Successfully removed ${jsonData.schoolName}.`, 'success');
    
}


function allDone(){
    if (completedSchools / totalSchools == 1.0){
        var audio = new Audio('congrats.mp3');

        audio.play().then(() => {
        alert('Congratulations!\nYou have finished the College Application Process!');
        }).catch((error) => {
        console.error('Error playing audio:', error);
        // if error playing sound, just show alert
        alert('Congratulations!\nYou have finished the College Application Process!');
        });
        
    }
}

</script>
</html>
