
<?php
    session_start();

    //retrieve school id number from result page
    if (isset($_GET["schoolnum"])){
        $ID = $_GET["schoolnum"];
    }
    else{
        $ID = null;
    }



    //connect to database
    $dbservername = "localhost";
    $dbusername = "root";
    $dbpassword = "";

    $conn = new mysqli($dbservername, $dbusername, $dbpassword);

    // Check that connection was successful
    if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
    }


    // SELECT SCHOOL DATA TABLE
    $sql = "USE COLLEGE_DATA";
    $result = mysqli_query($conn,$sql);


    $sql = "SELECT * FROM MAIN_DATA WHERE ID = $ID";
    $data = mysqli_query($conn,$sql);


    //  ID                      Unique id number[TBD if used elsewhwere]
    
    //
    //  HBCU                    Historically Black College/University [True/False]
    //  PBI                     Predominantly Black Institution [True/False]
    //  ANNHI                   Alaska Native/Native Hawaiian-serving institution [True/False]
    //  TRIBAL                  Tribal College/University [True/False]
    //  AANAPII                 Asian American/Native American/Pacific Islander-serving institution [True/False]
    //  HSI                     Hispanic-serving institution [True/False]
    //  NANTI                   Native American non-tribal institution [True/False]
    //  MEN_ONLY                Men-Only College [True/False]
    //  WOMEN_ONLY              Women-Only College [True/False]

    //                          
    //  P_AAOR                  Agriculture, Agriculture Operations, And Related Sciences
    //  P_NRC                   Natural Resources And Conservation
    //  P_ARCH                  Architecture And Related Services
    //  P_AECG                  Area, Ethnic, Cultural, Gender, And Group Studies
    //  P_CMJR                  Communication, Journalism, And Related Programs
    //  P_COMM                  Communications Technologies/Technicians And Support Services
    //  P_CMSC                  Computer And Information Sciences And Support Services
    //  P_PSCL                  Personal And Culinary Services
    //  P_EDUC                  Education
    //  P_ENGR                  Engineering
    //  P_ENTC                  Engineering Technologies And Engineering-Related Fields
    //  P_FLLL                  Foreign Languages, Literatures, And Linguistics
    //  P_FCSC                  Family And Consumer Sciences/Human Sciences
    //  P_LEGL                  Legal Professions And Studies
    //  P_ENGL                  English Language And Literature/Letters
    //  P_LAGH                  Liberal Arts And Sciences, General Studies And Humanities
    //  P_LBRY                  Library Science
    //  P_BIOL                  Biological And Biomedical Sciences
    //  P_MTHS                  Mathematics And Statistics
    //  P_MILT                  Military Technologies And Applied Sciences
    //  P_INTR                  Multi/Interdisciplinary Studies
    //  P_PRLF                  Parks, Recreation, Leisure, And Fitness Studies
    //  P_PHRL                  Philosophy And Religious Studies
    //  P_THEO                  Theology And Religious Vocations
    //  P_PSCI                  Physical Sciences
    //  P_STCH                  Science Technologies/Technicians
    //  P_PSYC                  Psychology
    //  P_HSLE                  Homeland Security, Law Enforcement, Firefighting And Related Protective Services
    //  P_PASS                  Public Administration And Social Service Professions
    //	P_SSCI                  Social Sciences
    //  P_CNST	                Construction Trades
    //  P_MECH	                Mechanic And Repair Technologies/Technicians
    //  P_PREC   	            Precision Production
    //  P_TRAN   	            Transportation And Materials Moving
    //  P_ARTS      	        Visual And Performing Arts
    //  P_HLTH       	        Health Professions And Related Programs
    //  P_BUSN         	        Business, Management, Marketing, And Related Support Services
    //  P_HIST          	    History
    //
    //  RET_RATE                Retention Rate
    //  COMPL_RATE              Completion rate within 150% expected time to complete


    if($data->num_rows == 1){

        $data = $data->fetch_assoc();

        
        $NAME = $data["NAME"];
        $CITY = $data["CITY"];
        $STATE = $data["STATE"];
        $ZIP = $data["ZIP"];
        $URL = $data["URL"];
        $PRICE_URL  = $data["PRICE_URL"];

        $PREDOMINANT_DEGREE = $data["PREDOMINANT_DEGREE"];
        $HIGHEST_DEG = $data["HIGHEST_DEG"];
             
        $HBCU = $data["HBCU"];
        $PBI = $data["PBI"];
        $ANNHI = $data["ANNHI"];
        $TRIBAL = $data["TRIBAL"];
        $AANAPII = $data["AANAPII"];
        $HSI = $data["HSI"];
        $NANTI = $data["NANTI"];
        
        $MEN_ONLY = $data["MEN_ONLY"];
        $WOMEN_ONLY = $data["WOMEN_ONLY"];

        $ADM_RATE = $data["ADM_RATE"];
        $SAT_AVG = $data["SAT_AVG"];

        $P_AAOR = $data["P_AAOR"];
        $P_NRC = $data["P_NRC"];
        $P_ARCH = $data["P_ARCH"];
        $P_AECG = $data["P_AECG"];
        $P_CMJR = $data["P_CMJR"];
        $P_COMM = $data["P_COMM"];
        $P_CMSC = $data["P_CMSC"];
        $P_PSCL = $data["P_PSCL"];
        $P_EDUC = $data["P_EDUC"];
        $P_ENGR = $data["P_ENGR"];
        $P_ENTC = $data["P_ENTC"];
        $P_FLLL = $data["P_FLLL"];
        $P_FCSC = $data["P_FCSC"];
        $P_LEGL = $data["P_LEGL"];
        $P_ENGL = $data["P_ENGL"];
        $P_LAGH = $data["P_LAGH"];
        $P_LBRY = $data["P_LBRY"];
        $P_BIOL = $data["P_BIOL"];
        $P_MTHS = $data["P_MTHS"];
        $P_MILT = $data["P_MILT"];
        $P_INTR = $data["P_INTR"];
        $P_PRLF = $data["P_PRLF"];
        $P_PHRL = $data["P_PHRL"];
        $P_THEO = $data["P_THEO"];
        $P_PSCI = $data["P_PSCI"];
        $P_STCH = $data["P_STCH"];
        $P_PSYC = $data["P_PSYC"];
        $P_HSLE = $data["P_HSLE"];
        $P_PASS = $data["P_PASS"];
        $P_SSCI = $data["P_SSCI"];
        $P_CNST	= $data["P_CNST"];
        $P_MECH	= $data["P_MECH"];
        $P_PREC = $data["P_PREC"]; 	            
        $P_TRAN = $data["P_TRAN"]; 	            
        $P_ARTS = $data["P_ARTS"];
        $P_HLTH = $data["P_HLTH"];
        $P_BUSN = $data["P_BUSN"];
        $P_HIST = $data["P_HIST"];
        
       
        $NUM_UGDS = $data["NUM_UGDS"];
        
        $UGDS_WHITE = $data["UGDS_WHITE"];
        $UGDS_BLACK = $data["UGDS_BLACK"];
        $UGDS_HISP = $data["UGDS_HISP"];
        $UGDS_ASIAN = $data["UGDS_ASIAN"];
        $UGDS_AIAN = $data["UGDS_AIAN"];
        $UGDS_NHPI = $data["UGDS_NHPI"];
        $UGDS_2MOR = $data["UGDS_2MOR"];
        $UGDS_NRA = $data["UGDS_NRA"];
        $UGDS_UNKN = $data["UGDS_UNKN"];
        
        $TUITIONFEE_IN = $data["TUITIONFEE_IN"];
        $TUITIONFEE_OUT = $data["TUITIONFEE_OUT"];
        
        $GRAD_STUDENTS = $data["GRAD_STUDENTS"];
        
        $TOTAL_STUDENTS = $data["TOTAL_STUDENTS"];
        
        $PERCENT_FEMALE = $data["PERCENT_FEMALE"];
        
        $RET_RATE = $data["RET_RATE"];
        $COMPL_RATE = $data["COMPL_RATE"];

        
        if ($TUITIONFEE_IN == NULL){
            $TUITIONFEE_IN = "<b>N/A</b>";
        }
        if ($TUITIONFEE_OUT == NULL){
            $TUITIONFEE_OUT = "<b>N/A</b>";
        }
        if ($SAT_AVG == NULL){
            $SAT_AVG = "<b>N/A</b>";
        }
        if ($ADM_RATE == NULL){
            $ADM_RATE = "<b>N/A</b>";
        }
        if ($PREDOMINANT_DEGREE == NULL){
            $PREDOMINANT_DEGREE = "<b>N/A</b>";
        }
        if ($TOTAL_STUDENTS == NULL){
            $TOTAL_STUDENTS = "<b>N/A</b>";
        }
        if ($COMPL_RATE == NULL){
            $COMPL_RATE = "<b>N/A</b>";
        }
        if ($RET_RATE == NULL){
            $RET_RATE = "<b>N/A</b>";
        }
        


        // Put all majors into an associative array which contains their name and percentage of degrees,
        // then sort by highest value

        $majors = array(

            "Agriculture, Agriculture Operations, And Related Sciences" => $P_AAOR,
            "Natural Resources And Conservation" => $P_NRC,
            "Architecture And Related Services" => $P_ARCH,
            "Area, Ethnic, Cultural, Gender, And Group Studies" => $P_AECG,
            "Communication, Journalism, And Related Programs" => $P_CMJR,
            "Communications Technologies/Technicians And Support Services" => $P_COMM,
            "Computer And Information Sciences And Support Services" => $P_CMSC,
            "Personal And Culinary Services" => $P_PSCL,
            "Education" => $P_EDUC,
            "Engineering" => $P_ENGR,
            "Engineering Technologies And Engineering-Related Fields" => $P_ENTC,
            "Foreign Languages, Literatures, And Linguistics" => $P_FLLL,
            "Family And Consumer Sciences/Human Sciences" => $P_FCSC,
            "Legal Professions And Studies" => $P_LEGL,
            "English Language And Literature/Letters" => $P_ENGL,
            "Liberal Arts And Sciences, General Studies And Humanities" => $P_LAGH,
            "Library Science" => $P_LBRY,
            "Biological And Biomedical Sciences" => $P_BIOL,
            "Mathematics And Statistics" => $P_MTHS,
            "Military Technologies And Applied Sciences" => $P_MILT,
            "Multi/Interdisciplinary Studies" => $P_INTR,
            "Parks, Recreation, Leisure, And Fitness Studies" => $P_PRLF,
            "Philosophy And Religious Studies" => $P_PHRL,
            "Theology And Religious Vocations" => $P_THEO,
            "Physical Sciences" => $P_PSCI,
            "Science Technologies/Technicians" => $P_STCH,
            "Psychology" => $P_PSYC,
            "Homeland Security, Law Enforcement, Firefighting And Related Protective Services" => $P_HSLE,
            "Public Administration And Social Service Professions" => $P_PASS,
            "Social Sciences" => $P_SSCI,
            "Construction Trades" => $P_CNST,
            "Mechanic And Repair Technologies/Technicians" => $P_MECH,
            "Precision Production" => $P_PREC,
            "Transportation And Materials Moving" => $P_TRAN,
            "Visual And Performing Arts" => $P_ARTS,
            "Health Professions And Related Programs" => $P_HLTH,
            "Business, Management, Marketing, And Related Support Services" => $P_BUSN,
            "History" => $P_HIST

        );

        arsort($majors);

        // Seperate names of majors from values to pass each separate array to chart.js for labels and values

        $sorted_major_names = array();
        $sorted_major_nums = array();

        foreach ($majors as $name => $num){

            array_push($sorted_major_names,$name);
            array_push($sorted_major_nums,($num * 100));

        }

    


    }
    else{
        print("ERROR, SPECIFIED SCHOOL NOT FOUND");
    }



    mysqli_close($conn);
   
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>

<html>
    <head>
        <link rel="stylesheet" href="infoStyle.css">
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

        <!--<button onclick="history.back()">Back to Results</button>-->
        <button style="float: left; margin-top: 20px; margin-right: 50px;" onclick="history.back()">Back to Results</button>
        
        <!--
        <style>
            h2,h3 {text-decoration: underline;}
        </style>
            -->

        <?php
            echo("<h1>$NAME</h1>");
            echo("<hr>");
        ?>

        <p class="p3">Disclaimer: If a section is blank or reading "N/A," then the respective data just isn't available for the college</p>

        <form>
            <div class="leftBoxEX">

            <h2>Basic Info</h2>

                <p class="location_info"> <b>Location:</b> <?php echo($CITY) ?>, <?php echo($STATE)?> </p>
                <p><span class="tab"></span> <b>Zip Code:</b> <?php echo($ZIP) ?> </p>
                
                <p class="link_info"> <b>Institution Website:</b> <a href=<?php echo("http://$URL") ?>><?php echo($URL) ?></a></p>
                <p class="link_info"> <b>Institution Cost-Calculator Webpage:</b> <a href=<?php echo("http://$PRICE_URL") ?>><?php echo($PRICE_URL) ?></a></p>

                <p>
                    <b>Number of Students:</b> <?php echo($TOTAL_STUDENTS) ?>
                </p>

                <p class="degree_info">
                    <b>Predominant Degree Awarded by Institution:</b> <?php echo($PREDOMINANT_DEGREE); ?>
                    <br><br>
                    <b>Highest Degree Awarded by Institution:</b> <?php echo($HIGHEST_DEG); ?>
                </p>

                <p class="admission_info">
                    <b>Acceptance Rate:</b>
                    <?php 
                        if (is_numeric($ADM_RATE)){
                            echo($ADM_RATE*100 . "%"); 
                        }
                        else{
                            echo($ADM_RATE . "%");
                        }
                    ?>
                </p>

                <p class="sat_info">
                    <b>Average SAT Score for Admission:</b> <?php echo($SAT_AVG); ?>
                </p>

                <p class="tuition_info">
                    <b>In-State-Tuition:</b> 
                    <?php 
                        if (is_numeric($TUITIONFEE_IN)){
                            echo("$" . number_format($TUITIONFEE_IN)); 
                        }
                        else{
                            echo($TUITIONFEE_IN);
                        }
                    ?>
                </p>
                <p class="tuition_info">
                    <b>Out-Of-State-Tuition:</b>
                    <?php 
                        if (is_numeric($TUITIONFEE_OUT)){
                            echo("$" . number_format($TUITIONFEE_OUT)); 
                        }
                        else{
                            echo($TUITIONFEE_OUT);
                        }
                    ?>
                </p>
                <!--
                <?php

                    if (is_numeric($RET_RATE)){
                        echo("<p>Retention Rate: " . ($RET_RATE*100) . "%</p>"); 
                    }
                    else{
                        echo("<p>Retention Rate: " . $RET_RATE);
                    }

                    if (is_numeric($COMPL_RATE)){
                        echo("<p>Completion Rate: " . ($COMPL_RATE*100) . "%</p>"); 
                    }
                    else{
                        echo("<p>Completion Rate: " . $COMPL_RATE);
                    }
                ?>
                -->
                </div>

            <div class="rightBoxEX">
                
                <h2 style="text-align: center">Demographics</h2>

                    <dev class="leftBoxINDemo">

                        <br><br><br>
                        <h3>Students By Race (Percent):</h3>

                        <div id="container1" style="height: 400px; width: 600px; position: center">
                            <canvas id="demographics"></canvas>
                        </div>

                        <script>
                        
                            var UGDS_WHITE = <?php echo($UGDS_WHITE); ?>;
                            var UGDS_BLACK = <?php echo($UGDS_BLACK); ?>;
                            var UGDS_HISP = <?php echo($UGDS_HISP); ?>;
                            var UGDS_ASIAN = <?php echo($UGDS_ASIAN); ?>;
                            var UGDS_AIAN = <?php echo($UGDS_AIAN); ?>;
                            var UGDS_NHPI = <?php echo($UGDS_NHPI); ?>;
                            var UGDS_2MOR = <?php echo($UGDS_2MOR); ?>;
                            var UGDS_NRA = <?php echo($UGDS_NRA); ?>;
                            var UGDS_UNKN = <?php echo($UGDS_UNKN); ?>;
                        
                            var categories = ["White","Black","Hispanic","Asian","American Indian/Alska Native","Native Hawaiian/Pacific Islander","Two or more Races","Non-resident aliens","Unknown"];
                        
                            var amounts = [UGDS_WHITE, UGDS_BLACK, UGDS_HISP, UGDS_ASIAN, UGDS_AIAN, UGDS_NHPI, UGDS_2MOR, UGDS_NRA, UGDS_UNKN];
                        
                            var colors = ["red","green","blue","orange","yellow","pink","grey","purple","black"];
                        
                            new Chart("demographics", {
                            type: "pie",
                            data: {
                                labels: categories,
                                datasets: [{backgroundColor: colors, data: amounts}]
                            }
                            });
                        
                        </script>
                </dev>

                <dev class="rightBoxINDemo">
                    <br><br><br>
                    <h3>Students By Gender (Percent):</h3>

                    <?php
                    $PERCENT_MALE = 100 - $PERCENT_FEMALE;

                    if ($PERCENT_FEMALE == 0 || $PERCENT_MALE == 0)  {
                        echo("<p><span style='color:red'>Data is missing</span> so a graph cannot be generated, regarding this stat, at this time.</p>");
                        
                        if ($PERCENT_FEMALE != 0) {
                            echo("<p><b>Percentage of Female Students:</b> $PERCENT_FEMALE%</p>");
                        }
                        else if ($PERCENT_MALE != 0) {
                            echo("<p><b>Percentage of Male Students:</b> $PERCENT_MALE%</p>");
                        }
                        
                        echo("<br><br>");
                    }
                    else {
                        echo('<div id="container2" style="height: 400px; width: 600px; float: center">');
                        echo('<canvas id="gender"></canvas>');
                        echo('</div>');
                    }
                    ?>

                    <!--<div id="container2" style="height: 400px; width: 600px; float: center">
                        <canvas id="gender"></canvas>
                    </div>-->
                    
                    <script>

                        var PERCENT_FEMALE = <?php echo($PERCENT_FEMALE); ?>;

                        var PERCENT_MALE = 100 - PERCENT_FEMALE;

                        var categories = ["Men","Women"];

                        var amounts = [PERCENT_MALE, PERCENT_FEMALE];

                        var colors = ["blue","pink"];

                        new Chart("gender", {
                        type: "pie",
                        data: {
                            labels: categories,
                            datasets: [{backgroundColor: colors, data: amounts}]
                        }
                        });

                    </script>
                </dev>

                <!--
                <br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
                <h3>Retention/Completion Rates:</h3>
                <?php

                    if (is_numeric($RET_RATE)){
                        echo("<p><b>Retention Rate:</b> " . ($RET_RATE*100) . "%</p>"); 
                    }
                    else{
                        echo("<p><b>Retention Rate:</b> " . $RET_RATE);
                    }

                    if (is_numeric($COMPL_RATE)){
                        echo("<p><b>Completion Rate:</b> " . ($COMPL_RATE*100) . "%</p>"); 
                    }
                    else{
                        echo("<p><b>Completion Rate:</b> " . $COMPL_RATE);
                    }
                ?>
                -->
            </div>

        <!--<div class="leftBoxAca">-->
        <dev class="bottomBoxEX">
            <h2 style="text-align: center">Academics</h2>

            <div class="leftBoxINAca">

                    <h3>Most Common Majors:</h3>

                    <h4>Top 3:</h4>

                    <?php

                        //display list of top 3 most awarded majors at selected college
                        for ($z = 0; $z < 3; $z++){

                            echo("<p><span class='tab'></span>". ($z + 1) . ". " . $sorted_major_names[$z] . ": " . $sorted_major_nums[$z] . "%</p>");


                        }

                        //cut down list of majors to top 10 most awarded for chart below
                        $sorted_major_names = array_slice($sorted_major_names,0,10);
                        $sorted_major_nums = array_slice($sorted_major_nums,0,10);

                    ?>


                    <br>
                    <h4>Top 10:</h4>

                    <div id="container3" style="height: 400px; width: 800px; position: center">
                        <canvas id="majors"></canvas>
                    </div>

                    <script>
                    var categories = <?php echo(json_encode($sorted_major_names)) ?>;

                    var amounts = <?php echo(json_encode($sorted_major_nums)) ?>;

                    new Chart("majors",
                        {
                            type: 'bar',
                            data: {
                                labels: categories,
                                datasets: [{label: "Percent of students in major", backgroundColor: "orange", data: amounts}]
                            }
                        }
                    );
                </script>
            </div>

            <div class="rightBoxINAca">
                <!--<br><br><br>-->
                <h3>Number of Graduate and Undergraduate Students:</h3>

                <?php
                if ($GRAD_STUDENTS == 0 || $NUM_UGDS == 0)  {
                    echo("<p><span style='color:red'>Data is missing</span> so a graph cannot be generated, regarding this stat, at this time.</p>");
                    
                    if ($GRAD_STUDENTS != 0) {
                        echo("<p><b>Number of Graduate Students:</b> $GRAD_STUDENTS</p>");
                    }
                    else if ($NUM_UGDS != 0) {
                        echo("<p><b>Number of Undergraduate Students:</b> $NUM_UGDS</p>");
                    }
                    
                    echo("<br><br>");
                }
                else {
                    echo('<div id="container4" style="height: 400px; width: 600px; position: center">');
                    echo('<canvas id="grad_undergrad"></canvas>');
                    echo('</div>');
                }
                ?>

                <!--<div id="container4" style="height: 400px; width: 600px; position: center">
                    <canvas id="grad_undergrad"></canvas>
                </div> -->
                
                <script>
                    var GRAD = <?php echo($GRAD_STUDENTS); ?>;
                    var UNDER = <?php echo($NUM_UGDS); ?>;

                    var categories = ["Graduate","Undergraduate"];

                    var amounts = [GRAD, UNDER];

                    var colors = ["brown","black"];

                    new Chart("grad_undergrad", {
                    type: "pie",
                    data: {
                        labels: categories,
                        datasets: [{backgroundColor: colors, data: amounts}]
                    }
                    });
                </script>

                <!--<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>-->
                <h3>Retention/Completion Rates:</h3>
                <?php

                    if (is_numeric($RET_RATE)){
                        echo("<p><b>Retention Rate:</b> " . ($RET_RATE*100) . "%</p>"); 
                    }
                    else{
                        echo("<p><b>Retention Rate:</b> " . $RET_RATE);
                    }

                    if (is_numeric($COMPL_RATE)){
                        echo("<p><b>Completion Rate:</b> " . ($COMPL_RATE*100) . "%</p>"); 
                    }
                    else{
                        echo("<p><b>Completion Rate:</b> " . $COMPL_RATE);
                    }
                ?>
            </div>    
        </dev>
        </form>
    </body>

    <footer>
    <hr>
    <p class="p1">All data used is provided by <a href="https://collegescorecard.ed.gov/data">College Scorecard.</a> 
    Data last updated: 2022</p>
    <p class="p1"> Graphs/Charts powered by <a href="https://www.chartjs.org/">Chart.js</a></p>
    </footer>

</html>