<?php

// Include PHPMailer files
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';

// Use PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;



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
    $subject = $conn->real_escape_string($_POST['subject']);
    $msg = $conn->real_escape_string($_POST['message']);

    if (!empty($name) && !empty($email)) {
        // Insert into database
        $sql = "INSERT INTO contact (name, email,phone,subject,message) VALUES ('$name', '$email', '$phone', '$subject','$msg')";
        if ($conn->query($sql) === TRUE) {
            echo "<div style='color:green;background-color:#fff;text-align:center'>Form submitted successfully!</div>";
            $mail = new PHPMailer();

try {
    // SMTP configuration
    $mail->isSMTP();
    $mail->Host = 'smtp.example.com'; // Replace with your SMTP host
    $mail->SMTPAuth = true;
    $mail->Username = 'vs2library@gmail.com'; // Replace with your SMTP username
    $mail->Password = 'VS2l@22';         // Replace with your SMTP password
    $mail->SMTPSecure = 'tls';                // Use 'ssl' or 'tls'
    $mail->Port = 587;                        // Port for TLS

    // Email settings
    $mail->setFrom('vs2library@gmail.com', 'VS2 Library');
    $mail->addAddress($email, 'Recipient Name');
    $mail->Subject = 'VS2 Library Inquiry Details from website';
    $mail->isHTML(true);
    $mail->Body = '<h1>This is a test email</h1><p>Sent using PHPMailer without Composer.</p>';

     $mail->send();
        //echo 'Email sent successfully.';
    
} 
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
