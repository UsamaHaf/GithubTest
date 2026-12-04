<?php

$host = "localhost";
$username = "root";
$password ="";
$database = "bscs_5c";

//Create Connection
$connection = mysqli_connect($host , $username, $password, $database);

if(!$connection){
    die("Connection Failed: " . mysqli_connect_error() );
}
// else{

//     echo("Database Connected Successfully");
// }
?>