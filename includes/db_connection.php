<?php
$servername = "localhost";
$username = "root";
$password = ""; // Adjust as per your setup
$database = "student_management";

try {
    $conn = new mysqli($servername, $username, $password, $database);
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    // echo "Database connected successfully!";
    // $conn->close();
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>