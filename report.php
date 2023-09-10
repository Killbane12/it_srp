<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report - IT Unit Service Request Portal - Ministry of Environment</title>
    <link href="css/report.css" rel="stylesheet"/>
</head>
<header>
    <div class="logoBx" onclick="window.location.href='#';">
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
        // Replace the database connection details accordingly
        $conn = mysqli_connect("localhost", "root", "", "ictunitportal");

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        $sql = "SELECT * FROM repair";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            $rowNumber = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<tr>';
                echo '<td>' . $rowNumber++ . '</td>';
                echo '<td>' . $row['device_type'] . '</td>';
                echo '<td>' . $row['serial_no'] . '</td>';
                echo '<td>' . $row['issue'] . '</td>';
                echo '<td>' . $row['date'] . '</td>';
                echo '<td>' . $row['emp_id'] . '</td>';
                echo '<td>';

                // Check if the "approval" value is 1 (approved)
                if ($row['approval'] == 1) {
                    echo '<input type="checkbox" name="approve[]" value="' . $row['record_id'] . '" checked disabled>';
                } else {
                    echo '<input type="checkbox" name="approve[]" value="' . $row['record_id'] . '">';
                }

                echo '</td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="7">No records found</td></tr>';
        }

        mysqli_close($conn);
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