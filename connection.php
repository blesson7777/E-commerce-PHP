<?php
    $server = "localhost";
    $username = "root";
    $password = "";
    $database = "vibgyor";

    $conn = mysqli_connect($server, $username, $password, $database);

    if($conn)
    {

    }
    else
    {
        echo "Error: Database connection failed.";
    }
?>