<?php
// Start a session
session_start();

// Check if the user is logged in as a director
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'director') {
    // Redirect to the login page
    header("Location: login.html");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report - IT Unit Service Request Portal - Ministry of Environment</title>
    <link href="css/report.css" rel="stylesheet"/>
</head>
<header>
    <div class="logoBx" onclick="window.location.href='index.html';">
        <img alt="image" class="logo_png" src="./img/logo_placeholder.png"/>
        <h1 class="logo_text">IT Unit <br/> Service Request Portal</h1>
    </div>
    <div class="help_link">
        <a href="help.html"><img alt="Help Icon" class="help-png" id="help-icon" src="img/logo_placeholder.png">
        </a>
        <a href="help.html"><label class="help_label" for="help-icon">Help</label></a>
    </div>

    <a href="logout.php">Logout</a>
</header>
<body>

<!--<table>-->
<!--    <thead>-->
<!--    <tr>-->
<!--        <th>No.</th>-->
<!--        <th>Device Type</th>-->
<!--        <th>Serial No.</th>-->
<!--        <th>Service / Issue</th>-->
<!--        <th>Date</th>-->
<!--        <th>Requested by</th>-->
<!--        <th>Approval</th>-->
<!--    </tr>-->
<!--    </thead>-->
<!--    <tbody>-->
<!--    <tr>-->
<!--        <td>1</td>-->
<!--        <td>Laptop</td>-->
<!--        <td>SN12345</td>-->
<!--        <td>Screen Replacement</td>-->
<!--        <td>Broken screen</td>-->
<!--        <td>John Doe</td>-->
<!--        <td>Approved</td>-->
<!--    </tr>-->
<!--    <tr>-->
<!--        <td>2</td>-->
<!--        <td>Printer</td>-->
<!--        <td>SN54321</td>-->
<!--        <td>Paper Jam</td>-->
<!--        <td>Issue with paper feed</td>-->
<!--        <td>Jane Smith</td>-->
<!--        <td>Pending</td>-->
<!--    </tr>-->
<!--    <tr>-->
<!--        <td>3</td>-->
<!--        <td>Desktop</td>-->
<!--        <td>SN98765</td>-->
<!--        <td>Software Installation</td>-->
<!--        <td>Install new software</td>-->
<!--        <td>Michael Johnson</td>-->
<!--        <td>Approved</td>-->
<!--    </tr>-->
<!--    </tbody>-->
<!--</table>-->

<form method="post" action="approve_records.php">
    <table>
        <thead>
        <tr>
            <th>No.</th>
            <th>Device Type</th>
            <th>Serial No.</th>
            <th>Service / Issue</th>
            <th>Date</th>
            <th>Requested by</th>
            <th>Approval</th>
        </tr>
        </thead>
        <tbody>
        <?php
        // Establish a database connection (replace with your connection details)
        $pdo = new PDO("mysql:host=localhost;dbname=ictunitportal", "root", "");

        // Fetch data from the 'repair' table
        $stmt = $pdo->query("SELECT repair.*, employee.name_initials FROM repair
                                     JOIN employee ON repair.emp_id = employee.emp_id");
        $count = 1;

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>{$count}</td>";
            echo "<td>{$row['device_type']}</td>";
            echo "<td>{$row['serial_no']}</td>";
            echo "<td>{$row['issue']}</td>";
            echo "<td>{$row['date']}</td>";
            echo "<td>{$row['name_initials']}</td>";
            $isChecked = ($row['approval'] == 1) ? "checked" : "";
            echo "<td><input type='checkbox' name='approval[]' value='approved' {$isChecked}></td>";
            echo "<input type='hidden' name='record_id[]' value='{$row['record_id']}'>";
            echo "</tr>";
            $count++;
        }
        ?>
        </tbody>
    </table>
    <input type="submit" name="submit" value="Submit">
</form>


<button class="learn-more">Print</button>


<!--<button>View all reports</button>-->
<!--<button>Admin Tools</button>-->

</body>
</html>