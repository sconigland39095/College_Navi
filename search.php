<!--  MAIN PAGE USED FOR SEARCHING THROUGH DATA AND DISPLAYING RESULTS      -->
<?php   
include_once("data.php");
session_start();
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
        <body style="overflow:hidden">

        <!--//////////////////   SEARCH FORM    ///////////////////////-->
        <!--<container class="left">-->

        <form method="get" action="result.php">
            <h2>College Navi Search</h2>
            <div class="leftBox">
            
            <label for="schoolname"><b>School Name:</b></label>
            <input type="text" id="schoolname" name="schoolname">

            <label for="schoolstate"><span class="tab"></span><b>State:</b></label>
            <select name="schoolstate" id="schoolstate">

                <option value="null">n/a</option>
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
            <br><br>

            <label for="sort"><b>Sort By:</b></label>
            <select name="sort" id="sort">

                <option value="null">n/a</option>
                <option value=" ORDER BY ADM_RATE DESC">Admission Rate Highest</option>
                <option value=" ORDER BY ADM_RATE ASC">Admission Rate Lowest</option>
                <option value=" ORDER BY SAT_AVG DESC">Avg. SAT Score Highest</option>
                <option value=" ORDER BY SAT_AVG ASC">Avg. SAT Score Lowest</option>
                <option value=" ORDER BY TOTAL_STUDENTS DESC">Number of Students Highest</option>
                <option value=" ORDER BY TOTAL_STUDENTS ASC">Number of Students Lowest</option>
            
            </select>

            <br><br>
            <span class="tab"></span>
            <input type="checkbox" id="hbcu" name="hbcu" value=" AND HBCU = 1">
            <label for="hbcu"> Historically Black College/University</label>
            <br><br>
            <span class="tab"></span>
            <input type="checkbox" id="pbi" name="pbi" value=" AND PBI = 1">
            <label for="pbi"> Predominantly Black Institution</label>
            <br><br>
            <span class="tab"></span>
            <input type="checkbox" id="annhi" name="annhi" value=" AND ANNHI = 1">
            <label for="annhi"> Alaska Native/Native Hawaiian-Serving Institution</label>
            <br><br>
            <span class="tab"></span>
            <input type="checkbox" id="tribal" name="tribal" value=" AND TRIBAL = 1">
            <label for="tribal"> Tribal College/University</label>
            <br><br>
            <span class="tab"></span>
            <input type="checkbox" id="aanapii" name="aanapii" value=" AND AANAPII = 1">
            <label for="aanapii"> Asian American/Native American/Pacific Islander-Serving Institution</label>
            <br><br>
            <span class="tab"></span>
            <input type="checkbox" id="hsi" name="hsi" value=" AND HSI = 1">
            <label for="hsi"> Hispanic-Serving Institution</label>
            <br><br>
            <span class="tab"></span>
            <input type="checkbox" id="nanti" name="nanti" value=" AND NANTI = 1">
            <label for="nanti"> Native American Non-Tribal Institution</label>
            <br><br>
            <span class="tab"></span>
            <input type="checkbox" id="men_only" name="men_only" value=" AND MEN_ONLY = 1">
            <label for="men_only"> Men-Only College</label>
            <br><br>
            <span class="tab"></span>
            <input type="checkbox" id="women_only" name="women_only" value=" AND WOMEN_ONLY = 1">
            <label for="women_only"> Women-Only College</label>
        </div> 
        

        <div class="rightBox">
            <br>
            <h4>Highest Degree Awarded:</h4>
            <input type="radio" id="certificate" name="highest_deg" value=" AND HIGHEST_DEG = 'CERTIFICATE'">
            <label for="certificate">Certificate</label>
            <br>
            <input type="radio" id="associates" name="highest_deg" value=" AND HIGHEST_DEG = 'ASSOCIATES'">
            <label for="associates">Associates</label>
            <br>
            <input type="radio" id="bachelors" name="highest_deg" value=" AND HIGHEST_DEG = 'BACHELORS'">
            <label for="bachelors">Bachelors</label>
            <br>
            <input type="radio" id="graduate" name="highest_deg" value=" AND HIGHEST_DEG = 'GRADUATE'">
            <label for="graduate">Graduate</label>
            
            <br><br><br><br>

            <h4>SAT Score Range:</h4>
            <label for="satmin">MIN:</label>
            <input type="number" id="satmin" name="satmin" min="400" max="1600" step="50">
            <label for="satmax">MAX:</label>
            <input type="number" id="satmax" name="satmax" min="400" max="1600" step="50">

            
            <br><br><br><br>

            <h4>Tuition:</h4>
            <label for="bachelors">In-State</label>
            <input type="radio" id="instate" name="tuitionstate" value=" AND TUITIONFEE_IN">
            <br>
            <label for="graduate">Out-Of-State</label>
            <input type="radio" id="outstate" name="tuitionstate" value=" AND TUITIONFEE_OUT" checked>
            <br>

            <label for="tuitionmin">MIN:</label>
            <input type="number" id="tuitionmin" name="tuitionmin" min="0" max="100000" step="1000">
            <label for="tuitionmax">MAX:</label>
            <input type="number" id="tuitionmax" name="tuitionmax" min="0" max="100000" step="1000">
        </div>

            <input class="searchButton" type="submit" id="searchbutton" value="Search" style="margin-right: 30px;">

        </form>
</body>

<footer>
    <hr>
    <p>All data used is provided by <a href="https://collegescorecard.ed.gov/data">College Scorecard.</a></p>
    <p>Data last updated: 2022</p>
</footer>  
  
</html>