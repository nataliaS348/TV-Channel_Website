<?php
// Database configuration
$db_host = 'localhost';     // Change if your database is on a different server
$db_user = 'root'; // Your MySQL username
$db_pass = ''; // Your MySQL password
$db_name = 'tv_channel';    // Database name

// Create connection
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>