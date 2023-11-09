
<?php

    //DOES NOTHING BUT DISPLAY SELECTED SCHOOLS ID NUMBER FOR NOW


    if (isset($_POST["schoolnum"])){
        $ID = $_POST["schoolnum"];
    }
    else{
        $ID = null;
    }

?>



<html>

    <?php


        if ($ID == null){
            echo("ERROR -- NO SCHOOL NUMBER");
        }
        else{
            echo("<h1>School Selected: #$ID</h1>");
        }


    ?>

</html>