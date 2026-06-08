<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(array("success" => false, "message" => "Connection failed"));
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $code = $conn->real_escape_string($_POST["code"]);
    $name = $conn->real_escape_string($_POST["name"]);
    $course = $conn->real_escape_string($_POST["course"]);
    $gender = $conn->real_escape_string($_POST["gender"]);
    
    if (empty($code) || empty($name) || empty($course) || empty($gender)) {
        echo json_encode(array("success" => false, "message" => "Please fill all fields"));
        exit;
    }
    
    $check = $conn->query("SELECT * FROM students WHERE code='$code'");
    if ($check->num_rows > 0) {
        echo json_encode(array("success" => false, "message" => "Code already exists"));
        exit;
    }
    
    $sql = "INSERT INTO students (code, name, course, gender) VALUES ('$code', '$name', '$course', '$gender')";
    
    if ($conn->query($sql)) {
        echo json_encode(array("success" => true, "message" => "Student added"));
    } else {
        echo json_encode(array("success" => false, "message" => "Error saving data"));
    }
    
} else {
    echo json_encode(array("success" => false, "message" => "Invalid request"));
}

$conn->close();

?>