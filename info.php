
<?php

    //retrieve school id number from result page
    if (isset($_POST["schoolnum"])){
        $ID = $_POST["schoolnum"];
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
    //  NAME                    School Name
    //  CITY                    City
    //  STATE                   State
    //  ZIP                     Zip Code
    //  URL                     School Website
    //  PRICE_URL               School's net price calculator page
    //  PREDOMINANT_DEGREE      Predominant level of degree awarded by institution
    //  HIGHEST_DEG             Highest level of degree awarded by institution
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

    //  ADM_RATE                Admission Rate
    //  SAT_AVG                 Average SAT score of admitted students
    //                          
    //  P_AAOR                  Percentage of degrees awarded in Agriculture, Agriculture Operations, And Related Sciences.
    //  P_NRC                   Percentage of degrees awarded in Natural Resources And Conservation.
    //  P_ARCH                  Percentage of degrees awarded in Architecture And Related Services.
    //  P_AECG                  Percentage of degrees awarded in Area, Ethnic, Cultural, Gender, And Group Studies.
    //  P_CMJR                  Percentage of degrees awarded in Communication, Journalism, And Related Programs.
    //  P_COMM                  Percentage of degrees awarded in Communications Technologies/Technicians And Support Services.
    //  P_CMSC                  Percentage of degrees awarded in Computer And Information Sciences And Support Services
    //  P_PSCL                  Percentage of degrees awarded in Personal And Culinary Services
    //  P_EDUC                  Percentage of degrees awarded in Education
    //  P_ENGR                  Percentage of degrees awarded in Engineering
    //  P_ENTC                  Percentage of degrees awarded in Engineering Technologies And Engineering-Related Fields
    //  P_FLLL                  Percentage of degrees awarded in Foreign Languages, Literatures, And Linguistics
    //  P_FCSC                  Percentage of degrees awarded in Family And Consumer Sciences/Human Sciences
    //  P_LEGL                  Percentage of degrees awarded in Legal Professions And Studies
    //  P_ENGL                  Percentage of degrees awarded in English Language And Literature/Letters
    //  P_LAGH                  Percentage of degrees awarded in Liberal Arts And Sciences, General Studies And Humanities
    //  P_LBRY                  Percentage of degrees awarded in Library Science
    //  P_BIOL                  Percentage of degrees awarded in Biological And Biomedical Sciences
    //  P_MTHS                  Percentage of degrees awarded in Mathematics And Statistics
    //  P_MILT                  Percentage of degrees awarded in Military Technologies And Applied Sciences
    //  P_INTR                  Percentage of degrees awarded in Multi/Interdisciplinary Studies
    //  P_PRLF                  Percentage of degrees awarded in Parks, Recreation, Leisure, And Fitness Studies
    //  P_PHRL                  Percentage of degrees awarded in Philosophy And Religious Studies
    //  P_THEO                  Percentage of degrees awarded in Theology And Religious Vocations
    //  P_PSCI                  Percentage of degrees awarded in Physical Sciences
    //  P_STCH                  Percentage of degrees awarded in Science Technologies/Technicians
    //  P_PSYC                  Percentage of degrees awarded in Psychology
    //  P_HSLE                  Percentage of degrees awarded in Homeland Security, Law Enforcement, Firefighting And Related Protective Services
    //  P_PASS                  Percentage of degrees awarded in Public Administration And Social Service Professions
    //	P_SSCI                  Percentage of degrees awarded in Social Sciences
    //  P_CNST	                Percentage of degrees awarded in Construction Trades
    //  P_MECH	                Percentage of degrees awarded in Mechanic And Repair Technologies/Technicians
    //  P_PREC   	            Percentage of degrees awarded in Precision Production
    //  P_TRAN   	            Percentage of degrees awarded in Transportation And Materials Moving
    //  P_ARTS      	        Percentage of degrees awarded in Visual And Performing Arts
    //  P_HLTH       	        Percentage of degrees awarded in Health Professions And Related Programs
    //  P_BUSN         	        Percentage of degrees awarded in Business, Management, Marketing, And Related Support Services
    //  P_HIST          	    Percentage of degrees awarded in History.
    //
    //
    //  NUM_UGDS                Total number of undergrads
    //
    //  UGDS_WHITE              Percentage of undergrads that are White
    //  UGDS_BLACK              Percentage of undergrads that are Black
    //  UGDS_HISP               Percentage of undergrads that are Hispanic
    //  UGDS_ASIAN              Percentage of undergrads that are Asian
    //  UGDS_AIAN               Percentage of undergrads that are American Indian/Alaska Native
    //  UGDS_NHPI               Percentage of undergrads that are Native Hawaiian/Pacific Islander
    //  UGDS_2MOR               Percentage of undergrads that are two or more races
    //  UGDS_NRA                Percentage of undergrads that are non-resident aliens
    //  UGDS_UNKN               Percentage of undergrads that race is unknown
    //
    //  TUITIONFEE_IN           In-state tuition and fees
    //  TUITIONFEE_OUT          Out-of-state tuition and fees
    //
    //  GRAD_STUDENTS           Number of graduate students
    //
    //  TOTAL_STUDENTS          Number of undergrad+grad students
    //
    //  PERCENT_FEMALE          Percent of students that are female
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
        

        //print_r($data);


    }
    else{
        print("ERROR, SPECIFIED SCHOOL NOT FOUND");
    }



    mysqli_close($conn);
   
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>

<html>
    <head>
        <link rel="stylesheet" href="mainstyle.css">
    </head>

    <body>

        <?php

            echo("<h1>$NAME</h1>");
            echo("<hr>");

        ?>


        <h2>Basic Info</h2>


            <!-- city,state,zip,url,price_url, highest degree, predominant degree ,acceptance, avg_sat, total students , tuition[in/out]-->


        <hr>



        <h2 class="center">Demographics</h2>

            <h3>By Race:</h3>

            <div id="container1" style="height: 400pxvh; width: 600px; position: left">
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

            <h3>By Gender:</h3>
            <!-- men/women ratio -->

        <hr>

        <h2 class="center">Academics</h2>



            <!-- undergrad/grad ratio //////////  most common majors  //////// retention + completion rates-->




        <hr>
    


    </body>


    <footer>
    <hr>
    <p>All data used is provided by <a href="https://collegescorecard.ed.gov/data">College Scorecard.</a></p>
    <p> Graphs/Charts powered by <a href="https://www.chartjs.org/">Chart.js</a></p>
    <p>Data last updated: 2022</p>
    </footer>

</html>