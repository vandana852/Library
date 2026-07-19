<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "vs2_library";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    echo "Database connection failed: " . $conn->connect_error;
    exit();
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $shift = $conn->real_escape_string($_POST['shift']);
    $duration = $conn->real_escape_string($_POST['duration']);
    $msg = $conn->real_escape_string($_POST['message']);

    if (!empty($name) && !empty($email)) {
        // Insert into database
        $sql = "INSERT INTO inquiry (name, email,phone,shift,duration,message) VALUES ('$name', '$email', '$phone', '$shift', '$duration', '$msg')";
        if ($conn->query($sql) === TRUE) {
            echo "<div style='color:green;background-color:#fff;text-align:center'>Form submitted successfully!</div>";
        } else {
            echo "Database error: " . $conn->error;
        }
    } else {
        echo "<div style='color:red;background-color:#fff;text-align:center'>All fields are required.</div>";
    }
} else {
    echo "Invalid request method.";
}

$conn->close();
?>
