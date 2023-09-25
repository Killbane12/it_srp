<?php
require_once('libraries/TCPDF/tcpdf.php');
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}

$pdo = new PDO("mysql:host=localhost;dbname=ictunitportal", "root", "");

if (isset($_GET['record_id'])) {
    $recordData = fetchDataForRecord($_GET['record_id']);
    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->SetFont('dejavusans', '', 14, '', true);

    $html = <<<EOD
<h1>Welcome to <a href="http://www.tcpdf.org" style="text-decoration:none;background-color:#CC0000;color:black;">&nbsp;<span style="color:black;">TC</span><span style="color:white;">PDF</span>&nbsp;</a>!</h1>
<i>This is the first example of TCPDF library.</i>
<p>This text is printed using the <i>writeHTMLCell()</i> method but you can also use: <i>Multicell(), writeHTML(), Write(), Cell() and Text()</i>.</p>
<p>Please check the source code documentation and other examples for further information.</p>
<p style="color:#CC0000;">TO IMPROVE AND EXPAND TCPDF I NEED YOUR SUPPORT, PLEASE <a href="http://sourceforge.net/donate/index.php?group_id=128076">MAKE A DONATION!</a></p>
EOD;

    $pdf->Cell(0, 10, 'Service / Issue: ' . $pdf->writeHTMLCell(0, 0, '', '', $recordData['service_issue'], 0, 1, 0, true, '', true), 0, 1);
    $pdf->Cell(0, 10, 'Date: ' . $recordData['date'], 0, 1);
    $pdf->Output('record.pdf', 'I');
} else {
    echo "Record ID is missing.";
}

function fetchDataForRecord($recordId)
{
    global $pdo;
    $stmt = $pdo->prepare("
        (SELECT 
            repair.record_id, 
            CASE 
                WHEN repair.device_type IS NOT NULL AND repair.serial_no IS NOT NULL THEN CONCAT(repair.issue, '<br/><p><b>Device type:- </b>', repair.device_type, '<br/><b>Serial no:- </b>', repair.serial_no,'<br/><b>Requested by:- </b>', employee.name_initials, ' (',employee.emp_division, ')<br/><b>Request ID:- </b>', repair.request_id, '</p>') 
                ELSE repair.issue 
            END as service_issue, 
            repair.date, 
            repair.emp_id, 
            repair.approval_ict_dir, 
            employee.name_initials, 
            employee.emp_division,
            'repair' as table_source
        FROM repair  
        JOIN employee ON repair.emp_id = employee.emp_id 
        WHERE repair.record_id = :recordId)
        
        UNION ALL 
        
        (SELECT 
            service.record_id, 
            CONCAT(service.service, '<br/><p><b>Requested by:- </b>', employee.name_initials, ' (',employee.emp_division, ')<br/> <b>Request ID:- </b>', service.request_id, '</p>') as service_issue, 
            service.date, 
            service.emp_id, 
            service.approval_ict_dir, 
            employee.name_initials, 
            employee.emp_division,
            'service' as table_source
        FROM service 
        JOIN employee ON service.emp_id = employee.emp_id 
        WHERE service.record_id = :recordId)");

    $stmt->bindParam(':recordId', $recordId, PDO::PARAM_INT);
    $stmt->execute();
    $recordData = $stmt->fetch(PDO::FETCH_ASSOC);
    return $recordData;
}

?>
