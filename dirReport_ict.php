<?php
// Start a session
session_start();

// Check if the user is logged in as an admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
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
</header>
<body>

<div class="logout_btn">
    <a class="logout_link" href="php/logout.php">Logout</a>
</div>

<form method="post" action="php/approve_records.php" class="report_table">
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
            echo "<td width='30%'>{$row['issue']}</td>";
            echo "<td>{$row['date']}</td>";
            echo "<td>{$row['name_initials']}</td>";
            $isChecked = ($row['approval'] == 1) ? "checked" : "";
//            echo "<td><input type='checkbox' name='approval[]' value='approved' {$isChecked} disabled></td>";
//            echo "<input type='hidden' name='record_id[]' value='{$row['record_id']}'>";


            echo "<td><button class='approval_option approve' value='1'>Approve</button>
                  <button class='approval_option decline' value='0'>Decline</button></td>";
            echo "</tr>";
            $count++;
        }
        ?>
        </tbody>
    </table>

    <hr>

    <!--    <button type="submit" name="submit">Submit</button>-->
</form>


<!--<button class="learn-more">Print</button>-->


<!--<button>View all reports</button>-->
<!--<button>Admin Tools</button>-->

</body>
</html>