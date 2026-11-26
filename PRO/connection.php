<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "patient";
    
    $con = mysqli_connect($servername,$username,$password,$dbname);

    
    if( $con)
        {
            //echo"Conncetion Successful";
        }
    else
        {
            echo"Connection Failed ";
        }
?>