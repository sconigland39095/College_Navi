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
    echo '<script>var userID = ' . json_encode($userid) . ';</script>';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account</title>
    <link rel="stylesheet" href="accountStyles.css">
</head>
<body>

    <header>
        <!-- https://www.youtube.com/watch?v=-wwzb42wkME -->
        <?php
            if (isset($_SESSION['USERNAME'])){
                $menu = array("checklist.php"=>"Application Checklist", "search.php"=>"College Search", "profile.php" => "Account");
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
    <h2 id= mainTitle>Account</h2>

    
    <div>
        <form id="additionalInfoForm">
            <div class="form-group">
                <label for="satScore">SAT Score:</label>
                <input type="number" id="satScore" name="satScore" required placeholder="Current SAT Score: <?php echo $currentSatScore; ?>">
                <button type="button" onclick="submitAdditionalInfo('satScore')">Submit SAT Score</button>
            </div>


            <div class="form-group">
                <label for="gpa">GPA:</label>
                <input type="number" step="0.01" id="gpa" name="gpa" required placeholder="Current GPA: <?php echo $currentGPA; ?>">
                <button type="button" onclick="submitAdditionalInfo('gpa')">Submit GPA</button>
            </div>

            <div class="form-group">
                <label for="state"><span class="tab"></span><b>State:</b></label>
                <select id="state" name="state" required>
                <option value="null" selected disabled hidden> <?php echo empty($currentState) ? 'No state selected' : 'Current State: ' . $currentState; ?></option>
                    <option value="AL">Alabama</option>
                    <option value="AK">Alaska</option>
                    <option value="AZ">Arizona</option>
                    <option value="AR">Arkansas</option>
                    <option value="CA">California</option>
                    <option value="CO">Colorado</option>
                    <option value="CT">Connecticut</option>
                    <option value="DE">Delaware</option>
                    <option value="FL">Florida</option>
                    <option value="GA">Georgia</option>
                    <option value="HI">Hawaii</option>
                    <option value="ID">Idaho</option>
                    <option value="IL">Illinois</option>
                    <option value="IN">Indiana</option>
                    <option value="IA">Iowa</option>
                    <option value="KS">Kansas</option>
                    <option value="KY">Kentucky</option>
                    <option value="LA">Louisiana</option>
                    <option value="ME">Maine</option>
                    <option value="MD">Maryland</option>
                    <option value="MA">Massachusetts</option>
                    <option value="MI">Michigan</option>
                    <option value="MN">Minnesota</option>
                    <option value="MS">Mississippi</option>
                    <option value="MO">Missouri</option>
                    <option value="MT">Montana</option>
                    <option value="NE">Nebraska</option>
                    <option value="NV">Nevada</option>
                    <option value="NH">New Hampshire</option>
                    <option value="NJ">New Jersey</option>
                    <option value="NM">New Mexico</option>
                    <option value="NY">New York</option>
                    <option value="NC">North Carolina</option>
                    <option value="ND">North Dakota</option>
                    <option value="OH">Ohio</option>
                    <option value="OK">Oklahoma</option>
                    <option value="OR">Oregon</option>
                    <option value="PA">Pennsylvania</option>
                    <option value="RI">Rhode Island</option>
                    <option value="SC">South Carolina</option>
                    <option value="SD">South Dakota</option>
                    <option value="TN">Tennessee</option>
                    <option value="TX">Texas</option>
                    <option value="UT">Utah</option>
                    <option value="VT">Vermont</option>
                    <option value="VA">Virginia</option>
                    <option value="WA">Washington</option>
                    <option value="WV">West Virginia</option>
                    <option value="WI">Wisconsin</option>
                    <option value="WY">Wyoming</option>
                </select>
                <button type="button" onclick="submitAdditionalInfo('state')">Submit State</button>

            </div>

            <div class="form-group">
                <label for="commonApp">
                    CommonApp:
                    <input type="checkbox" id="commonApp" name="commonApp" <?php echo $isCommonApp ? 'checked' : ''; ?>>
                    <span class="checkmark"></span>
                </label>
                <button type="button" onclick="submitAdditionalInfo('commonApp')">Submit CommonApp</button>
            </div>
        </form>
    </div>

    <div id="notificationContainer" class="notification-container"></div>

    <script>
        console.log(userID);
        function validateSatScore() {
            var satScoreInput = document.getElementById('satScore');
            var satScore = parseInt(satScoreInput.value, 10);

            if (isNaN(satScore) || satScore < 400 || satScore > 1600 || (satScore % 10 !== 0)) {
                alert('SAT Score must be between 400 and 1600 in increments of 10.');
                satScoreInput.value = '';
                return false;
            }

            return true;
        }

        function validateGPA() {
            var gpaInput = document.getElementById('gpa');
            var gpa = parseFloat(gpaInput.value);

            if (isNaN(gpa) || gpa < 0 || gpa > 4.0) {
                alert('GPA must be a number between 0 and 4.0.');
                gpaInput.value = '';
                return false;
            }

            return true;
        }

        function validateState() {
            var stateInput = document.getElementById('state');
            console.log(stateInput);

            if (stateInput.value.trim() === 'null') {
                alert('Please select a state.');
                return false;
            }

            return true;
        }
        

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

        function submitAdditionalInfo(field) {
            var successMessage = document.getElementById('successMessage');

            if (field === 'satScore' && validateSatScore()) {
                var satScore = document.getElementById('satScore').value;
                console.log(satScore);

                // AJAX request using fetch
                fetch('updateSatScore.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'userID=' + userID + '&satScore=' + satScore,
                })
                .then(response => response.text())
                .then(data => {
                    console.log(data);
                })
                .catch(error => {
                    console.error('Error:', error);
                });
                displayNotification('Successfully updated SAT Score to: ' + satScore, 'success');
            }

            if (field === 'gpa' && validateGPA()) {
                var gpa = document.getElementById('gpa').value;

                // AJAX request using fetch
                fetch('updateGPA.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'userID=' + userID + '&gpa=' + gpa,
                })
                .then(response => response.text())
                .then(data => {
                    console.log(data);
                })
                .catch(error => {
                    console.error('Error:', error);
                });

                displayNotification('Successfully updated GPA to: ' + gpa, 'success');
            }

            if (field === 'state' && validateState()) {
                var state = document.getElementById('state').value;

                // AJAX request using fetch
                fetch('updateState.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'userID=' + userID + '&state=' + state,
                })
                .then(response => response.text())
                .then(data => {
                    console.log(data);
                })
                .catch(error => {
                    console.error('Error:', error);
                });

                displayNotification('Successfully updated State to: ' + state, 'success');
            }

            if (field === 'commonApp') {
                var commonAppStatus = document.getElementById('commonApp').checked;
                
                // AJAX request using fetch
                fetch('updateCommonApp.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'userID=' + userID + '&commonAppStatus=' + commonAppStatus,
                })
                .then(response => response.text())
                .then(data => {
                    console.log(data);
                })
                .catch(error => {
                    console.error('Error:', error);
                });

                displayNotification('Successfully updated Common App to: ' + commonAppStatus, 'success');
            }

            
        }
    </script>

</body>
</html>