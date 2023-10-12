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
    <title>ICT Unit Admin Panel - IT Unit Service Request Portal - Ministry of Environment</title>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <link href="css/font-family.css" rel="stylesheet"/>
    <link href="css/headerSection.css" rel="stylesheet"/>
    <link href="css/report.css" rel="stylesheet"/>
    <link href="css/report-2.css" rel="stylesheet"/>
    <!--    <link href="css/originals/report-2-original.css" rel="stylesheet"/>-->
    <link rel="stylesheet" href="css/libraries/sweetalert2.css">

    <script src="js/libraries/sweetalert2.all.js"></script>
    <script src="js/libraries/jquery-3.6.0.js"></script>
    <script src="js/http_kit.fontawesome.com_9ff8af40aa.js" crossorigin="anonymous"></script>
</head>
<header>
    <div class="logoBx sticky" id="pageHeader" onclick="window.location.href='index.html';">
        <img alt="image" class="logo_png" src="./img/logo_placeholder.png"/>
        <h1 class="logo_text">IT Unit <br/> Service Request Portal</h1>
    </div>
    <div class="help_link">
        <a href="help.html"><img alt="Help Icon" class="help-png" id="help-icon" src="img/help.png"></a>

        <a href="help.html"><label class="help_label" for="help-icon">Help</label></a>
    </div>
</header>

<body>

<div class="titleBox">
    <h1 class="title">ICT Unit Admin Panel</h1>
<!--    <br><span class="title_division" id="titleDivision">(ICT Unit)</span>-->
</div>

<div class="logout_btn" onclick="window.location.href='php/logout.php';">
    <p class="logout_link">Logout</p>
</div>

<div class="report_table">
    <table id="data-table">
        <thead>
        <tr>
            <th style="width:5%; text-align: center">No.</th>
            <th style="width:40%">Service / Issue</th>
            <th style="width:20%; text-align: center">Date</th>
            <th style="width:20%; text-align: center">ICT Director's Approval</th>
            <th style="width:fit-content; text-align: center">Options</th>
        </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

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
                        let requestId = item.request_id;
                        let approvalText;
                        let approvalBgClr;
                        let statusButton;

                        if (approvalState === null) {
                            approvalText = "Not yet approved by the director";
                            approvalBgClr = "rgba(56,54,51,0.1)";
                        } else if (approvalState === 1) {
                            approvalText = "Approved";
                            approvalBgClr = "#08A80019";
                        } else {
                            approvalText = "Declined";
                            approvalBgClr = "#FF000019";
                        }

                        console.log(requestId + " " + approvalText);

                        // TODO : Service and repair should have 2 different start buttons
                        // TODO : For services : After clicked on 'Start Service' it should update to 'Service Complete'. Then it can be disabled.

                        if (item.status === null && approvalState === 1) {
                            statusButton = `<button class="options enabled startRepair" id="startRepairBtn"  onclick="startRepair('${item.request_id}','${item.table_source}');"><i class="fa-solid fa-pen-to-square"></i>Start Repair</button>`;

                        } else if (item.status === null && approvalState === null || approvalState === 0) {
                            statusButton = `<button class="options disabled" id="disabledStatusBtn" disabled><i class="fa-solid fa-pen-to-square"></i>Start Repair</button>`;

                        } else {
                            statusButton = `<button class="options enabled updateStatus" id="statusBtnBtn"><i class="fa-solid fa-pen-to-square"></i>Update Status</button>`;
                        }

                        $("#data-table tbody").append(`
                        <tr>
                            <td style="text-align: center">${index + 1}</td>
                            <td width=30%>${item.service_issue}</td>
                            <td style="text-align: center; vertical-align: middle">${item.date}</td>
                            <!-- <td>${item.name_initials}</td> -->
                            <td valign="middle" class=approval_column style="background-color: ${approvalBgClr}; vertical-align: middle">
                                <!-- <button class="approval_option approve" data-record-id="${item.record_id}" onclick="approveOrDecline(this, 'approve', '${tableSource}')">Approve</button>
                                <button class="approval_option decline" data-record-id="${item.record_id}" onclick="approveOrDecline(this, 'decline', '${tableSource}')">Decline</button> -->
                                <p class="default"> ${approvalText}</p>
                            </td>
                            <td style="align-content: center; vertical-align: middle">
                                <div class="options_column">
                                    ${statusButton}
                                    <div class="options_group">
                                        <button class="options enabled" onclick="window.location.href='php/generate_pdf.php?record_id=${requestId}'"><i class="fa-solid fa-file"></i>View</button>
                                        <button class="options enabled"><i class="fa-solid fa-print"></i>Print<br><span style="font-size: 0.7em">(Firefox only)</span> </button>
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
        // document.getElementById("startRepairBtn").setAttribute('onclick','writeLED(1,1)')
    }

    updateTable();


    function startRepair(reqId, tableSource) {
        console.log(reqId);
        Swal.fire({
            title: 'Confirm marking as "Repair Started"?',
            text: 'Are you sure you wish to label this request as "Repair Started"?',
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#08a800bf",
            cancelButtonColor: "#f54444",
            confirmButtonText: "Yes",
            cancelButtonText: "No",
            backdrop: 'rgba(0,0,0,0.6)',
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "php/update_request_status.php",
                    method: "POST",
                    data: {
                        request_id: reqId,
                        table_source: tableSource,
                    },
                    success: function (response) {
                        if (response === "success") {
                            Swal.fire("Updated", "", "success").then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire("Error", "Failed to update request status", "error");
                        }
                    },
                    error: function () {
                        Swal.fire("Error", "Failed to update request status", "error");
                    },
                });
            }
        });
    }

    // When the user scrolls the page, execute myFunction
    // window.onscroll = function() {myFunction()};
    //
    // // Get the header
    // var header = document.getElementById("pageHeader");
    //
    // // Add the sticky class to the header when you reach its scroll position. Remove "sticky" when you leave the scroll position
    // function myFunction() {
    //     if (window.pageYOffset > 0) {
    //         header.classList.add("sticky");
    //     } else {
    //         header.classList.remove("sticky");
    //     }
    // }


</script>

<div class="footer">
</div>
</body>
</html>