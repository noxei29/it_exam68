<?php 
    $host = "localhost";
    $username = "root";
    $password = "";
    $dbname = "it_exam";

    $conn = mysqli_connect($host, $username, $password, $dbname);
    if(mysqli_connect_errno()) {
        echo "Falied connect!". mysqli_connect_error();
        exit();
    } else {
        echo "";
    }
?>