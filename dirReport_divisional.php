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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Call the function during initial page load
        updateTable();
    </script>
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
    <table id="data-table">
        <thead>
        <tr>
            <th width="5%">No.</th>
            <th width="35%">Service / Issue</th>
            <th width="15%">Date</th>
            <th width="15%">Requested by</th>
            <th style="width:fit-content">Approval</th>
        </tr>
        </thead>
        <tbody></tbody>
    </table>


    <!--    <button type="submit" name="submit">Submit</button>-->
</div>

<!--<button class="learn-more">Print</button>-->
<script>
    function approve_alert(button) {
        const recordId = button.getAttribute('data-record-id');

        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, approve it!"
        }).then((result) => {
            if (result.isConfirmed) {
                // Send an AJAX request to update the approval_div_dir column
                // Replace 'your_update_script.php' with the actual script that updates the database.
                $.ajax({
                    url: 'php/your_update_script.php',
                    method: 'POST',
                    data: {record_id: recordId},
                    success: function (response) {
                        if (response === 'success') {
                            Swal.fire("Approved!", "", "success").then(() => {
                                // Reload the current page after the user clicks "Ok" in the success alert
                                window.location.reload();
                            });
                        } else {
                            Swal.fire("Error", "Failed to update approval status", "error");
                        }
                    },
                    error: function () {
                        Swal.fire("Error", "Failed to update approval status", "error");
                    }
                });
            }
        });
    }


    function updateTable() {
        $.ajax({
            url: 'your_data_fetch_script.php', // Replace with the script that fetches data
            method: 'GET',
            dataType: 'json', // Expect JSON data
            success: function (data) {
                // Clear existing table data
                $('#data-table tbody').empty();

                // Populate the table with the new data
                data.forEach(function (row, index) {
                    $('#data-table tbody').append(`
                    <tr>
                        <td>${index + 1}</td>
                        <td width='30%'>${row.service_issue}</td>
                        <td>${row.date}</td>
                        <td>${row.name_initials}</td>
                        <td class='approval_column'>
                            <button class='approval_option approve' onclick='approve_alert()'>Approve</button>
                            <button class='approval_option decline'>Decline</button>
                        </td>
                    </tr>
                `);
                });
            },
            error: function () {
                console.log("Failed to fetch new data");
            }
        });
    }

</script>

<div class="footer">
</div>
</body>
</html>