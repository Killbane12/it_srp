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
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    // set document information
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor('Nicola Asuni');
    $pdf->SetTitle('TCPDF Example 002');
    $pdf->SetSubject('TCPDF Tutorial');
    $pdf->SetKeywords('TCPDF, PDF, example, test, guide');

    // remove default header/footer
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);


    // set default monospaced font
    $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

    // set margins
    $pdf->SetMargins(PDF_MARGIN_LEFT, 15, PDF_MARGIN_RIGHT);

//    $fontname = TCPDF_FONTS::addTTFfont('./libraries/TCPDF/fonts/iskpota.ttf', 'TrueTypeUnicode', '', 32);
     $pdf->SetFont('freeserif', '', 14, true);
    $pdf->AddPage();
//    $pdf->SetFont($fontname, '', 14, '', true);


    $html = '<h1 style="text-align: center">Request for IT related repairs and services <a href="http://www.tcpdf.org" style="text-decoration:none;background-color:#CC0000;color:black;">&nbsp;<span style="color:black;">TC</span><span style="color:white;">PDF</span>&nbsp;</a>!</h1>
    <table border="0" style="width: 100%">
    <tbody>
        <tr style="font-size: small">
            <td style="width: 8%">To: </td>
            <td style="width: 65%">Information & Communication Technology Unit</td>
            <td rowspan="3" style="width: 26%"> <div style="padding: 15px">&nbsp;ICT/01/12/</div></td>
        </tr>
        <tr style="font-size: small">
            <td>From: </td>
            <td>Director</td>
        </tr>
    </tbody>
    </table>
    <br><hr>
    <p>This text is printed using the <i>writeHTMLCell()</i> method but you can also use: <i>Multicell(), writeHTML(), Write(), Cell() and Text()</i>.</p>
    <p>Please check the source code documentation and other examples for further information.</p>
    <p style="color:#CC0000;">TO IMPROVE AND EXPAND TCPDF I NEED YOUR SUPPORT, PLEASE <a href="http://sourceforge.net/donate/index.php?group_id=128076">MAKE A DONATION!</a></p>';


    $pdf->Cell(0, 10, 'Service / Issue: ' . $pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true), 0, 1);


    $pdf->Cell(0, 10, 'Date: ' . $recordData['date'], 0, 1);


    if ($recordData['approval_ict_dir'] === 1) {
        $divApproval = '<b>approve</b> / <s>decline</s> the';
    } else if ($recordData['approval_ict_dir'] === 0) {
        $divApproval = '<s>approve</s> / <b>decline</b> the';
    } else {
        $divApproval = '<i><b>have not yet approved</b></i>';
    }


    $pdf->Cell(0, 10, '', 0, 1);


    $pdf->writeHTMLCell(0, 0, '', '', '‍ෙගදර ගෙදර ග‍ෙදර මව් ඇ ඒ වි ටි ඤ ඥ ' . $divApproval . ' above ' . $recordData['table_source'] . ' request.', 0, 1, 0, true, '', true);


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
            repair.approval_div_dir, 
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
            service.approval_div_dir, 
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
