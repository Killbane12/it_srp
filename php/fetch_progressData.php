<?php
// Start a session
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=ictunitportal", "root", "");

if (isset($_GET['request_id'])) {
    $requestId = $_GET['request_id'];
    $tableSource = $_GET['table_Source'];

    if ($tableSource === 'repair') {

        $stmt1 = $pdo->prepare("
        SELECT 
            repair.record_id, 
            repair.device_type, 
            repair.serial_no, 
            repair.issue as service_issue, 
            repair.date, 
            repair.emp_id, 
            repair.request_id, 
            repair.approval_div_dir, 
            repair.div_dir_approval_date, 
            repair.approval_ict_dir, 
            repair.ict_dir_approval_date, 
            employee.name_initials, 
            employee.emp_division, 
            employee.emp_designation, 
            'repair' as table_source 
        FROM 
            repair 
            JOIN employee ON repair.emp_id = employee.emp_id 
        WHERE 
            repair.request_id = :request_id");

        // Bind the request ID parameter
        $stmt1->bindParam(':request_id', $requestId, PDO::PARAM_INT);

        if ($stmt1->execute()) {
            $data = $stmt1->fetch(PDO::FETCH_ASSOC);
            echo json_encode($data);
        } else {
            echo json_encode(array());
            echo "error";
        }
    }
    else {
        $stmt2 = $pdo->prepare("
        SELECT  
            service.record_id , 
            service.service as service_issue, 
            service.date, 
            service.emp_id, 
            service.request_id,
            service.approval_div_dir, 
            service.div_dir_approval_date, 
            service.approval_ict_dir, 
            service.ict_dir_approval_date, 
            employee.name_initials, 
            employee.emp_division,
            employee.emp_designation,
            'service' as table_source 
        FROM 
            service 
            JOIN employee ON service.emp_id = employee.emp_id 
        WHERE 
            service.request_id = :request_id");

        // Bind the request ID parameter
        $stmt2->bindParam(':request_id', $requestId, PDO::PARAM_INT);

        if ($stmt2->execute()) {
            $data = $stmt2->fetch(PDO::FETCH_ASSOC);
            echo json_encode($data);
        } else {
            echo json_encode(array());
            echo "error";
        }
    }
} else {
    echo json_encode(array()); // Return an empty JSON array if the user is not authorized
    echo "error";
}
?>