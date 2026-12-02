<?php
    // connect to the database: server name, username, password, database name
    $server = "localhost";
    $username = "root";
    $password = "";
    $database = "kickstore";
    
    $conn = mysqli_connect("$server", "$username", "$password", "$database");

    // if the connection failed, stop and show the error
    if($conn)
        {
            $dbmessage = null;
        }else
        {
            $dbmessage = "connection Failed";
        }
?>
