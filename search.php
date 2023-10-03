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
<input type="color">
<input type="date">
<input type="datetime-local">
<input type="email">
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
<form>

    <label for="Name">School Name:</label>
    <input type="text" id="schoolname" name="schoolname">

    <label for="Name">State:</label>
    <select name="schoolstate" id="schoolstate">

        <option value="NULL">N/A</option>
        <option value="Alaska">Alaska</option>
        <option value="AZ">Arizona</option>
        <option value="Arkansas">Arkansas</option>
        <option value="CA">California</option>
        <option value="Colorado">Colorado</option>
        <option value="Connecticut">Connecticut</option>
        <option value="Delaware">Delaware</option>
        <option value="FL">Florida</option>
        <option value="Georgia">Georgia</option>
        <option value="Hawaii">Hawaii</option>
        <option value="Idaho">Idaho</option>
        <option value="Illinois">Illinois</option>
        <option value="Indiana">Indiana</option>
        <option value="Iowa">Iowa</option>
        <option value="Kansas">Kansas</option>
        <option value="Kentucky">Kentucky</option>
        <option value="Louisiana">Louisiana</option>
        <option value="Maine">Maine</option>
        <option value="MD">Maryland</option>
        <option value="Massachusetts">Massachusetts</option>
        <option value="Michigan">Michigan</option>
        <option value="Minnesota">Minnesota</option>
        <option value="Mississippi">Mississippi</option>
        <option value="Missouri">Missouri</option>
        <option value="Montana">Montana</option>
        <option value="Nebraska">Nebraska</option>
        <option value="Nevada">Nevada</option>
        <option value="New Hampshire">New Hampshire</option>
        <option value="New Jersey">New Jersey</option>
        <option value="New Mexico">New Mexico</option>
        <option value="New York">New York</option>
        <option value="North Carolina">North Carolina</option>
        <option value="North Dakota">North Dakota</option>
        <option value="Ohio">Ohio</option>
        <option value="OK">Oklahoma</option>
        <option value="Oregon">Oregon</option>
        <option value="Pennsylvania">Pennsylvania</option>
        <option value="Rhode Island">Rhode Island</option>
        <option value="South Carolina">South Carolina</option>
        <option value="South Dakota">South Dakota</option>
        <option value="Alabama">Alabama</option>
        <option value="TN">Tennessee</option>
        <option value="TX">Texas</option>
        <option value="UT">Utah</option>
        <option value="Vermont">Vermont</option>
        <option value="Virginia">Virginia</option>
        <option value="Washington">Washington</option>
        <option value="West Virginia">West Virginia</option>
        <option value="Wisconsin">Wisconsin</option>
        <option value="Wyoming">Wyoming</option>


    </select>





</form>



<!-- PROCESS SEARCH FORM INTO SQL QUERY AND RETRIEVE INFORMATION FROM DATABASE -->









<!--//////////////////    RESULTS TABLE     ///////////////////////-->
<table>






</table>

</body>

</html>