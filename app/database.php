<?php

$host = "db";
$username = "user";
$password = "password";
$database = "mydatabase";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed");
}

?>