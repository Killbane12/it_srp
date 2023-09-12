<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Project/PHP/PHPProject.php to edit this template
-->
<html>
<head>
    <meta charset="UTF-8">
    <title></title>
</head>
<body>

<?php
// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ictunitportal";

// Create a database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user input
$username = $_POST['username'];
$password = $_POST['password'];

// Query the database to check user credentials
$sql = "SELECT * FROM user WHERE username = '$username' AND password = '$password'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $role = $row['role'];

    // Start a session
    session_start();

    // Store the user's role in a session variable
    $_SESSION['role'] = $role;

    // Redirect based on user role
    if ($role === 'admin') {
        header("Location: admin.php");
    } elseif ($role === 'director') {
        header("Location: report.php");
    } else {
        echo "Invalid role!";
    }
} else {
    echo "Invalid username or password!";
}

// Close the database connection
$conn->close();
?>


</body>
</html>
