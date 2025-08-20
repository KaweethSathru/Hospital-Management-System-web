<?php

    $database= new mysqli("localhost","root","","HMS_DB");
    if ($database->connect_error){
        die("Connection failed:  ".$database->connect_error);
    }

?>