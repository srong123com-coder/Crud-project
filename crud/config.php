<?php
$host = "localhost";
$user = "root";
$password = ""; // your MySQL password
$database = "db_list";

$conn = new mysqli($host, $user, $password, $database, 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully!";
