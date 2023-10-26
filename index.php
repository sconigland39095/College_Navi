<!--  MAIN PAGE USED FOR SEARCHING THROUGH DATA AND DISPLAYING RESULTS      -->

<?php   include_once("data.php")  ?>

<!--    Filters to add to search:

search by name [auto complete/regex search]

filter by state [drop down]

filter by highest degree awarded [drop down]

filter by sat score [slider]

SORT BY NAME/SAT SCORE/ACCEPTANCE RATE

FILTER/SORT BY TOTAL NUMBER OF STUDENTS [SLIDER FOR FILTER]

CHECKBOX FOR SCHOOL QUALIFIERS


<input type="button">
<input type="checkbox">
<input type="file">
<input type="hidden">
<input type="image">
<input type="month">
<input type="number">
<input type="password">
<input type="radio">
<input type="range">
<input type="reset">
<input type="search">
<input type="submit">
<input type="tel">
<input type="text">
<input type="time">
<input type="url">
<input type="week">

-->

<html>
    <head>
        <title>College-Navi</title>
    </head>

<body>

    <!--//////////////////   SEARCH FORM    ///////////////////////-->
    <form method="post" action="result.php">

        <label for="schoolname">School Name:</label>
        <input type="text" id="schoolname" name="schoolname">

        <label for="schoolstate">State:</label>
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

        <label for="sort">Sort By:</label>
        <select name="sort" id="sort">

            <option value="null">n/a</option>
            <option value=" ORDER BY ADM_RATE DESC">Admission Rate Highest</option>
            <option value=" ORDER BY ADM_RATE ASC">Admission Rate Lowest</option>
            <option value=" ORDER BY SAT_AVG DESC">Avg. SAT Score Highest</option>
            <option value=" ORDER BY SAT_AVG ASC">Avg. SAT Score Lowest</option>
            <option value=" ORDER BY TOTAL_STUDENTS DESC">Number of Students Highest</option>
            <option value=" ORDER BY TOTAL_STUDENTS ASC">Number of Students Lowest</option>
        
        </select>

        <br>
        <label for="hbcu"> Historically Black College/University</label>
        <input type="checkbox" id="hbcu" name="hbcu" value=" AND HBCU = 1">
        <br>
        <label for="pbi"> Predominantly Black Institution</label>
        <input type="checkbox" id="pbi" name="pbi" value=" AND PBI = 1">
        <br>
        <label for="annhi"> Alaska Native/Native Hawaiian-serving institution</label>
        <input type="checkbox" id="annhi" name="annhi" value=" AND ANNHI = 1">
        <br>
        <label for="tribal"> Tribal College/University</label>
        <input type="checkbox" id="tribal" name="tribal" value=" AND TRIBAL = 1">
    
        <!--
        //  HBCU                    Historically Black College/University [True/False]
        //  PBI                     Predominantly Black Institution [True/False]
        //  ANNHI                   Alaska Native/Native Hawaiian-serving institution [True/False]
        //  TRIBAL                  Tribal College/University [True/False]
        //  AANAPII                 Asian American/Native American/Pacific Islander-serving institution [True/False]
        //  HSI                     Hispanic-serving institution [True/False]
        //  NANTI                   Native American non-tribal institution [True/False]
        //  MEN_ONLY                Men-Only College [True/False]
        //  WOMEN_ONLY              Women-Only College [True/False]
        -->

        <br>
        <input type="submit" id="searchbutton" value="Search" style="color:green">

    </form>

    <!-- 
    // Functionality for methods and displaying the checklist 
    // Will have to create containers for the search and for the checklist
    // AKA make look nice (boring)
    -->

    <h2>College Checklist</h2>
    <script src= "methodsChecklist.js"></script>
    <script src= "displayChecklist.js"></script>

</body>

<footer>
    <hr>
    <p>All data used is provided by <a href="https://collegescorecard.ed.gov/data">College Scorecard.</a></p>
    <p>Data last updated: 2022</p>
</footer>  
  
</html>