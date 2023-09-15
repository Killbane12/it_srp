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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.all.min.js"></script>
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

<div class="titleBox">
    <h1 class="title">Divisional Director's Approval</h1>
</div>

<div class="logout_btn" onclick="window.location.href='php/logout.php';">
    <p class="logout_link">Logout</p>
</div>

<div class="report_table">
    <table>
        <thead>
        <tr>
            <th>No.</th>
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
                                     JOIN employee ON repair.emp_id = employee.emp_id WHERE repair.approval_div_dir IS NULL");
        $count = 1;

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $recordID = $row['record_id'];
            $serviceIssue = "{$row['issue']}<br>Device type: {$row['device_type']}<br>Serial no: {$row['serial_no']}";

            echo "<tr>";
            echo "<td width='5%'>{$count}</td>";
            echo "<td width='35%'>{$serviceIssue}</td>";
            echo "<td width='15%'>{$row['date']}</td>";
            echo "<td width='15%'>{$row['name_initials']}</td>";
//            $isChecked = ($row['approval_div_dir'] == 1) ? "approved" : "";
//            echo "<td><input type='checkbox' name='approval[]' value='approved' {$isChecked}></td>";
//            echo "<input type='hidden' name='record_id[]' value='{$row['record_id']}'>";
            echo "<td width='25%'><button class='approval_option approve' onclick='approve_alert()'>Approve</button>
                  <button class='approval_option decline'>Decline</button></td>";
            echo "</tr>";
            $count++;
        }
        ?>
        </tbody>
    </table>
    <!--    <button type="submit" name="submit">Submit</button>-->
</div>

<!--<button class="learn-more">Print</button>-->
<script>
    function approve_alert() {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'your_redirect_url.php'
                Swal.fire(
                    'Deleted!',
                    'Your file has been deleted.',
                    'success'
                )
            } else {

            }
        })
    }
</script>
</body>
</html>