<?php
// Start a session
session_start();

// Check if the user is logged in as a director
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.all.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://kit.fontawesome.com/9ff8af40aa.js" crossorigin="anonymous"></script>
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
    <h1 class="title">ICT UNIT Admin Panel</h1>
</div>

<div class="logout_btn" onclick="window.location.href='php/logout.php';">
    <p class="logout_link">Logout</p>
</div>

<div class="report_table">
    <table id="data-table">
        <thead>
        <tr>
            <th style="width:5%">No.</th>
            <th style="width:40%">Service / Issue</th>
            <th style="width:20%">Date</th>
            <!--            <th style="width:15%">Requested by</th>-->
            <th style="width:20%">Approval</th>
            <th style="width:fit-content">Options</th>
        </tr>
        </thead>
        <tbody></tbody>
    </table>


</div>

<button class="learn-more">Print</button>
<script>
    function updateTable() {
        $.ajax({
            url: 'php/fetch_data_ictUnit.php',
            method: 'GET',
            dataType: 'json', // Expect JSON data
            success: function (data) {
                // Clear existing table data
                $('#data-table tbody').empty();

                // Populate the table with the new data
                if (data.length === 0) {
                    // If there are no records, display a message in the table body
                    $('#data-table tbody').append('<tr><td colspan="5" class="empty_table">No records available</td></tr>');
                } else {
                    // Populate the table with the new data
                    data.forEach(function (item, index) {
                        const tableSource = item.table_source; // Assuming there's a field named table_source in your data
                        let approvalState = item.approval_ict_dir;
                        let approvalText = "";
                        let aprv_clr;

                        if (approvalState === null) {
                            approvalText = "Not yet approved by the director.";
                            aprv_clr = "rgba(56,51,51,0.1)";
                        } else if (approvalState === 1) {
                            approvalText = "Approved!";
                            aprv_clr = "#08A80019";
                        } else {
                            approvalText = "Declined!";
                            aprv_clr = "#FF000019";
                        }

                        $("#data-table tbody").append(`
                        <tr>
                            <td>${index + 1}</td>
                            <td width=30%>${item.service_issue}</td>
                            <td>${item.date}</td>
                            <!-- <td>${item.name_initials}</td> -->
                            <td class=approval_column style="background-color: ${aprv_clr}">
                                <!-- <button class="approval_option approve" data-record-id="${item.record_id}" onclick="approveOrDecline(this, 'approve', '${tableSource}')">Approve</button>
                                <button class="approval_option decline" data-record-id="${item.record_id}" onclick="approveOrDecline(this, 'decline', '${tableSource}')">Decline</button> -->
                                <p class="default"> ${approvalText}</p>
                            </td>
                            <td style="align-content: center">
                                <div class="options_column">
                                    <button class="options approve"><i class="fa-solid fa-pen-to-square"></i>Update Status</button>
                                    <div class="options_group">
                                        <button class="options approve"><i class="fa-solid fa-file"></i>View</button>
                                        <button class="options approve"><i class="fa-solid fa-print"></i>Print</button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    `);
                    });
                }
            },
            error: function () {
                console.log("Failed to fetch new data");
            }
        });
    }

    // Calling updateTable the function during initial page load
    updateTable();

    // function approveOrDecline(button, action, tableSource) {
    //     let recordId = button.getAttribute("data-record-id");
    //     let confirmationText = action === "approve" ? "Approve!" : "Decline!";
    //
    //     Swal.fire({
    //         title: `Are you sure you want to ${action}?`,
    //         text: "You won't be able to revert this decision!",
    //         icon: "warning",
    //         showCancelButton: true,
    //         confirmButtonColor: action === "approve" ? "#08a800bf" : "#ff0000bf",
    //         cancelButtonColor: "#808080",
    //         confirmButtonText: confirmationText,
    //     }).then((result) => {
    //         if (result.isConfirmed) {
    //             $.ajax({
    //                 url: "php/update_approval_divisional.php",
    //                 method: "POST",
    //                 data: {
    //                     record_id: recordId,
    //                     action: action, // Pass the action (approve or decline)
    //                     table_source: tableSource, // Pass the table source (repair or service)
    //                 },
    //                 success: function (response) {
    //                     if (response === "success") {
    //                         Swal.fire(action === "approve" ? "Approved!" : "Declined!", "", "success").then(() => {
    //                             window.location.reload();
    //                         });
    //                     } else {
    //                         Swal.fire("Error", "Failed to update approval status", "error");
    //                     }
    //                 },
    //                 error: function () {
    //                     Swal.fire("Error", "Failed to update approval status", "error");
    //                 },
    //             });
    //         }
    //     });
    // }

</script>

<div class="footer">
</div>
</body>
</html>