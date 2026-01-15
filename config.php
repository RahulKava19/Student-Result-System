<?php
$host = 'localhost'; // Database host
$user = 'root'; // Database username
$password = ''; // Database password
$database = 'project'; // Your database name

$link = mysqli_connect($host, $user, $password, $database);

// Check connection
if ($link === false) {
    die('Error: Could not connect. ' . mysqli_connect_error());
}
?>
