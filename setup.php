<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection Error: " . $conn->connect_error);
}

$sql = "CREATE DATABASE IF NOT EXISTS student_db";
$conn->query($sql);

$conn->select_db("student_db");

$sql = "CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    course VARCHAR(100) NOT NULL,
    gender VARCHAR(20) NOT NULL
)";

if ($conn->query($sql)) {
    echo "Database and table created successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();

?>