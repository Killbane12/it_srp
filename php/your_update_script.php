<?php
// Assuming you have already established a database connection
$pdo = new PDO("mysql:host=localhost;dbname=ictunitportal", "root", "");

// Check if record_id is provided via POST
if (isset($_POST['record_id'])) {
    $recordId = $_POST['record_id'];

    // Update the database using prepared statements
    $stmt = $pdo->prepare("UPDATE repair SET approval_div_dir = 1 WHERE record_id = :record_id");
    $stmt->bindParam(':record_id', $recordId, PDO::PARAM_INT);

    // Execute the update
    if ($stmt->execute()) {
        // Update successful
        echo 'success';
    } else {
        // Update failed
        echo 'error';
    }
} else {
    // record_id not provided in POST data
    echo 'error';
}
?>
<?php
