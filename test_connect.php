<?php

$host = "localhost";
$user = "root";      
$pass = "1234";          
$port = 3306;
$dbname = "campus";  


$conn = new mysqli($host, $user, $pass, $dbname, $port);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connected successfully to the '$dbname' database!";
}


$conn->close();
?>
