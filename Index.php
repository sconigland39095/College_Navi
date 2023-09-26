
<?php
//  Data used is institution data obtained from: https://collegescorecard.ed.gov/data/documentation/
//
//  DATABASE NAME: COLLEGE_DATA
//  TABLE NAME: MAIN_DATA
//
//

//  DATABASE_ATTRIBUTE_NAME           DESCRIPTION
////////////////////////////////////////////////////////////////////////////////
//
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
//


$servername = "localhost";
$username = "root";
$password = "password";

$conn = new mysqli($servername, $username, $password);

// Check that connection was successful
if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}

// Create and use college_data database
$sql = "CREATE DATABASE IF NOT EXISTS COLLEGE_DATA";
$result = mysqli_query($conn,$sql);

$sql = "USE COLLEGE_DATA";
$result = mysqli_query($conn,$sql);

// Checks if MAIN_DATA table already exists so it does not try to create it twice
if ( mysqli_num_rows(mysqli_query($conn,"SHOW TABLES LIKE 'MAIN_DATA'")) == 0 ){

    // Creates and populates table with data if it does not already exist
    $sql = "CREATE TABLE IF NOT EXISTS MAIN_DATA(

        ID INT PRIMARY KEY,
        NAME VARCHAR(100),
        CITY VARCHAR(30),
        STATE VARCHAR(4),

        ZIP VARCHAR(15),                 
        URL VARCHAR(150),
        PRICE_URL VARCHAR(200),
        PREDOMINANT_DEGREE VARCHAR(15),
        HIGHEST_DEG VARCHAR(15),
       
        HBCU BOOL,
        PBI BOOL,
        ANNHI BOOL,
        TRIBAL BOOL,
        AANAPII BOOL,
        HSI BOOL,
        NANTI BOOL,
        MEN_ONLY BOOL,
        WOMEN_ONLY BOOL,

        ADM_RATE DOUBLE,
        SAT_AVG INT,
                                
        P_AAOR DOUBLE,
        P_NRC DOUBLE,
        P_ARCH DOUBLE,
        P_AECG DOUBLE,
        P_CMJR DOUBLE,
        P_COMM DOUBLE,           
        P_CMSC DOUBLE,           
        P_PSCL DOUBLE,           
        P_EDUC DOUBLE,              
        P_ENGR DOUBLE,              
        P_ENTC DOUBLE,               
        P_FLLL DOUBLE,    
        P_FCSC DOUBLE,   
        P_LEGL DOUBLE,
        P_ENGL DOUBLE,
        P_LAGH DOUBLE,
        P_LBRY DOUBLE,
        P_BIOL DOUBLE,
        P_MTHS DOUBLE,
        P_MILT DOUBLE,
        P_INTR DOUBLE,
        P_PRLF DOUBLE,
        P_PHRL DOUBLE,
        P_THEO DOUBLE,
        P_PSCI DOUBLE,
        P_STCH DOUBLE,
        P_PSYC DOUBLE, 
        P_HSLE DOUBLE, 
        P_PASS DOUBLE, 
        P_SSCI DOUBLE, 
        P_CNST DOUBLE, 
        P_MECH DOUBLE,
        P_PREC DOUBLE,
        P_TRAN DOUBLE,
        P_ARTS DOUBLE,
        P_HLTH DOUBLE, 
        P_BUSN DOUBLE,
        P_HIST DOUBLE,
       
       
        NUM_UGDS INT,
       
        UGDS_WHITE DOUBLE,            
        UGDS_BLACK DOUBLE,
        UGDS_HISP DOUBLE, 
        UGDS_ASIAN DOUBLE,
        UGDS_AIAN DOUBLE,
        UGDS_NHPI DOUBLE,
        UGDS_2MOR DOUBLE,
        UGDS_NRA DOUBLE,
        UGDS_UNKN DOUBLE,
       
        TUITIONFEE_IN INT,
        TUITIONFEE_OUT INT,
       
        GRAD_STUDENTS INT,
       
        TOTAL_STUDENTS INT,
       
        PERCENT_FEMALE DOUBLE,
       
        RET_RATE DOUBLE,
        COMPL_RATE DOUBLE
       

    )";


    $result = mysqli_query($conn,$sql);

    print("<h1>TABLE CREATED</h1>");


    
    // Gets data from csv file and puts it into database
    $file = fopen('COLLEGE_DATA.csv', 'r');


    while ( !feof($file) && ($index <= 5110) ){

        $line = fgets($file);

        $line_data = str_getcsv($line, ',');

        print("<h3>school " . $index . " done.</h3>");

        $name = $line_data[1] ?? NULL;
        $id = $line_data[0] ?? NULL;
        $city = $line_data[2] ?? NULL;
        $state = $line_data[3] ?? NULL;
        $zip = $line_data[4] ?? NULL;
        $url = $line_data[5] ?? NULL;
        $price_url = $line_data[6] ?? NULL;
        
        $highest_deg = $line_data[8] ?? NULL;
        $predominant_degree = $line_data[7] ?? NULL;

        $PBI = $line_data[10] ?? NULL;
        $HBCU = $line_data[9] ?? NULL;
        $ANNHI = $line_data[11] ?? NULL;
        $TRIBAL = $line_data[12] ?? NULL;
        $AANAPII = $line_data[13] ?? NULL;
        $HSI = $line_data[14] ?? NULL;
        $NANTI = $line_data[15] ?? NULL;
        $MEN_ONLY = $line_data[16] ?? NULL;
        $WOMEN_ONLY = $line_data[17] ?? NULL;

        $ADM_RATE = $line_data[18] ?? NULL;
        $SAT_AVG = $line_data[19] ?? NULL;

        $P_NRC = $line_data[21] ?? NULL;        
        $P_AAOR = $line_data[20] ?? NULL;
        $P_ARCH = $line_data[22] ?? NULL;
        $P_AECG = $line_data[23] ?? NULL;
        $P_CMJR = $line_data[24] ?? NULL;
        $P_COMM = $line_data[25] ?? NULL;           
        $P_CMSC = $line_data[26] ?? NULL;           
        $P_PSCL = $line_data[27] ?? NULL;           
        $P_EDUC = $line_data[28] ?? NULL;              
        $P_ENGR = $line_data[29] ?? NULL;              
        $P_ENTC = $line_data[30] ?? NULL;               
        $P_FLLL = $line_data[31] ?? NULL;    
        $P_FCSC = $line_data[32] ?? NULL;   
        $P_LEGL = $line_data[33] ?? NULL;
        $P_ENGL = $line_data[34] ?? NULL;
        $P_LAGH = $line_data[35] ?? NULL;
        $P_LBRY = $line_data[36] ?? NULL;
        $P_BIOL = $line_data[37] ?? NULL;
        $P_MTHS = $line_data[38] ?? NULL;
        $P_MILT = $line_data[39] ?? NULL;
        $P_INTR = $line_data[40] ?? NULL;
        $P_PRLF = $line_data[41] ?? NULL;
        $P_PHRL = $line_data[42] ?? NULL;
        $P_THEO = $line_data[43] ?? NULL;
        $P_PSCI = $line_data[44] ?? NULL;
        $P_STCH = $line_data[45] ?? NULL;
        $P_PSYC = $line_data[46] ?? NULL; 
        $P_HSLE = $line_data[47] ?? NULL; 
        $P_PASS = $line_data[48] ?? NULL; 
        $P_SSCI = $line_data[49] ?? NULL; 
        $P_CNST = $line_data[50] ?? NULL; 
        $P_MECH = $line_data[51] ?? NULL;
        $P_PREC = $line_data[52] ?? NULL;
        $P_TRAN = $line_data[53] ?? NULL;
        $P_ARTS = $line_data[54] ?? NULL;
        $P_HLTH = $line_data[55] ?? NULL; 
        $P_BUSN = $line_data[56] ?? NULL;
        $P_HIST = $line_data[57] ?? NULL;


        $NUM_UGDS = $line_data[58] ?? NULL;
       
        $UGDS_WHITE = $line_data[59] ?? NULL;            
        $UGDS_BLACK = $line_data[60] ?? NULL;
        $UGDS_HISP = $line_data[61] ?? NULL; 
        $UGDS_ASIAN = $line_data[62] ?? NULL;
        $UGDS_AIAN = $line_data[63] ?? NULL;
        $UGDS_NHPI = $line_data[64] ?? NULL;
        $UGDS_2MOR = $line_data[65] ?? NULL;
        $UGDS_NRA = $line_data[66] ?? NULL;
        $UGDS_UNKN = $line_data[67] ?? NULL;
       
        $TUITIONFEE_IN = $line_data[68] ?? NULL;
        $TUITIONFEE_OUT = $line_data[69] ?? NULL;
       
        $GRAD_STUDENTS = $line_data[70] ?? NULL;
       
        $TOTAL_STUDENTS = $line_data[71] ?? NULL;
       
        $PERCENT_FEMALE = $line_data[72] ?? NULL;
       
        $RET_RATE = $line_data[73] ?? NULL;
        $COMPL_RATE = $line_data[74] ?? NULL;

        

        //insert statement

        $sql = "INSERT INTO MAIN_DATA (
            ID,
            NAME,
            CITY,
            STATE,
            ZIP,
            URL,
            PRICE_URL,
            PREDOMINANT_DEGREE,
            HIGHEST_DEG,
            HBCU,
            PBI,
            ANNHI,
            TRIBAL,
            AANAPII,
            HSI,
            NANTI,
            MEN_ONLY,
            WOMEN_ONLY,
            ADM_RATE,
            SAT_AVG,
        
            P_AAOR,
            P_NRC,
            P_ARCH,
            P_AECG,
            P_CMJR,
            P_COMM,
            P_CMSC,
            P_PSCL,
            P_EDUC,
            P_ENGR,
            P_ENTC,
            P_FLLL,
            P_FCSC,
            P_LEGL,
            P_ENGL,
            P_LAGH,
            P_LBRY,
            P_BIOL,
            P_MTHS,
            P_MILT,
            P_INTR,
            P_PRLF,
            P_PHRL,
            P_THEO,
            P_PSCI,
            P_STCH,
            P_PSYC, 
            P_HSLE,
            P_PASS,
            P_SSCI,
            P_CNST,
            P_MECH,
            P_PREC,
            P_TRAN,
            P_ARTS,
            P_HLTH,
            P_BUSN,
            P_HIST,
        
            NUM_UGDS,
        
            UGDS_WHITE,
            UGDS_BLACK,
            UGDS_HISP,
            UGDS_ASIAN,
            UGDS_AIAN,
            UGDS_NHPI,
            UGDS_2MOR,
            UGDS_NRA,
            UGDS_UNKN,
        
            TUITIONFEE_IN,
            TUITIONFEE_OUT,
        
            GRAD_STUDENTS,
        
            TOTAL_STUDENTS,
        
            PERCENT_FEMALE,
        
            RET_RATE,
            COMPL_RATE
        ) 
        VALUES 
        (
            
            $id,
            '$name',
            '$city',
            '$state',
            '$zip',
            '$url',
            '$price_url',
            
            '$predominant_degree',
            '$highest_deg',

            $HBCU,
            $PBI,
            $ANNHI, 
            $TRIBAL, 
            $AANAPII, 
            $HSI, 
            $NANTI, 
            $MEN_ONLY, 
            $WOMEN_ONLY,
            $ADM_RATE,
            $SAT_AVG, 

            $P_AAOR,
            $P_NRC,       
            $P_ARCH,
            $P_AECG,
            $P_CMJR,
            $P_COMM,           
            $P_CMSC,           
            $P_PSCL,           
            $P_EDUC,              
            $P_ENGR,              
            $P_ENTC,               
            $P_FLLL,    
            $P_FCSC,   
            $P_LEGL,
            $P_ENGL,
            $P_LAGH,
            $P_LBRY,
            $P_BIOL,
            $P_MTHS,
            $P_MILT,
            $P_INTR,
            $P_PRLF,
            $P_PHRL,
            $P_THEO,
            $P_PSCI,
            $P_STCH,
            $P_PSYC, 
            $P_HSLE, 
            $P_PASS, 
            $P_SSCI, 
            $P_CNST, 
            $P_MECH,
            $P_PREC,
            $P_TRAN,
            $P_ARTS,
            $P_HLTH, 
            $P_BUSN,
            $P_HIST,

            $NUM_UGDS,
        
            $UGDS_WHITE,            
            $UGDS_BLACK,
            $UGDS_HISP, 
            $UGDS_ASIAN,
            $UGDS_AIAN,
            $UGDS_NHPI,
            $UGDS_2MOR,
            $UGDS_NRA,
            $UGDS_UNKN,
        
            $TUITIONFEE_IN,
            $TUITIONFEE_OUT,
        
            $GRAD_STUDENTS,
        
            $TOTAL_STUDENTS,
        
            $PERCENT_FEMALE,
        
            $RET_RATE,
            $COMPL_RATE


        )";

        

        $result = mysqli_query($conn,$sql);
        

    }

    print("<h5>Database Loading Complete.</h5>");

    fclose($file);
    
    
}




mysqli_close($conn);

?>


<html>
<head>



</head>
<body>


<br>HELLO





</body>

</html>