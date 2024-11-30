<?php 
    $host = "localhost";
    $user = "root";
    $password = "";
    $databse = "web_development_assignment";

    $conn = mysqli_connect($host,$user,$password,$databse);

    if(!$conn){
        die("Connection failed!" . mysqli_connect_error());
    }
?>