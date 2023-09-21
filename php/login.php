<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title></title>
</head>
<body>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ictunitportal";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = $_POST['username'];
$sql = "SELECT * FROM user WHERE username = '$username'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    session_start();
    $_SESSION['role'] = $row['role'];
    $_SESSION['division'] = $row['division'];

    if ($_SESSION['role'] === 'admin') {
        header("Location: ../ictUnitReport.php");
    } elseif ($_SESSION['role'] === 'director') {
        if ($_SESSION['division'] != 'ICT Unit') {
            header("Location: ../dirReport_divisional.php");
        } else {
            header("Location: ../dirReport_ict.php");
        }
    } else {
        echo "Invalid role!";
    }
} else {
    echo "Invalid username!";
}

$conn->close();
?>
</body>
</html>
