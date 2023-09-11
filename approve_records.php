<?php
if (isset($_POST["submit"])) {
    if (isset($_POST["approve"]) && is_array($_POST["approve"])) {
        // Replace the database connection details accordingly
        $conn = mysqli_connect("localhost", "root", "", "ictunitportal");

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        foreach ($_POST["approve"] as $recordId) {
            $recordId = intval($recordId);
            $isChecked = isset($_POST['approval_' . $recordId]) ? 1 : 0;
            if ($isChecked == 1){
                // Perform the database update to set 'approval' to 1 for approved records
                $sql = "UPDATE repair SET approval = 1 WHERE record_id = $recordId";
            } else{
                // Perform the database update to set 'approval' to 1 for approved records
                $sql = "UPDATE repair SET approval = 0 WHERE record_id = $recordId";
            }



            if (mysqli_query($conn, $sql)) {
                // Record updated successfully
            } else {
                // Handle the update error
                echo "Error updating record: " . mysqli_error($conn);
            }
        }

        mysqli_close($conn);
    }
}

// Redirect back to your original page or perform any other actions
header("Location: report.php");
?>
