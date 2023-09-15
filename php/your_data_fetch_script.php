<?php
$pdo = new PDO("mysql:host=localhost;dbname=ictunitportal", "root", "");

$stmt = $pdo->query("
    (SELECT CASE WHEN repair.device_type IS NOT NULL AND repair.serial_no IS NOT NULL THEN CONCAT(repair.issue, '<br/><p>Device type:- ', repair.device_type, '<br/>Serial no:- ', repair.serial_no,'</p>') ELSE repair.issue END as service_issue, repair.date, repair.emp_id, repair.approval_div_dir, employee.name_initials
    FROM repair
    JOIN employee ON repair.emp_id = employee.emp_id
    WHERE repair.approval_div_dir IS NULL)
    UNION ALL
    (SELECT service.service as service_issue, service.date, service.emp_id, service.approval_div_dir, employee.name_initials
    FROM service
    JOIN employee ON service.emp_id = employee.emp_id
    WHERE service.approval_div_dir IS NULL)
    ORDER BY date
");

$data = array();

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $data[] = $row;
}

echo json_encode($data);
?>
