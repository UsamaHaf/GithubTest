<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "university_db";

// Create Connection
$conn = mysqli_connect(
    $host,
    $username,
    $password,
    $database
);

// Check Connection
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

echo "Database Connected Successfully!";

?>
