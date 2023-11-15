<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College-Checklist</title>
    <link rel="stylesheet" type="text/css" href="checklistStyles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <button onclick="window.location.href='search.php'">Return to search</button>

    <h2>College Checklist</h2>
    
    <div id="checklistContainer">
        
        <!-- 
        Will need to create another js file that creates the main checklist
        for now, its manually implemented. 
        -->
        <ul id= mainChecklist>
            <li>task 1</li>
            
            <li>College List <hr>
                <ul id="checklist"></ul>
            </li>
            
            <li>task 2</li>
            <li>task 3</li>
        </ul>
    </div>
    
    <script src="methodsChecklist.js"></script>
    <script src="displayChecklist.js"></script>
</body>
</html>
