<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Establish a MySQLi database connection (replace with your own connection code)

    $host = 'localhost';
    $username = 'root';
    $password = '';
    $dbname = 'ictunitportal';
    $db = new mysqli($host, $username, '', $dbname);

    // Check the connection
    if ($db->connect_error) {
        die("Connection failed: " . $db->connect_error);
    }

    // Your input array from JavaScript
    $itemData = $_POST['itemData'];

    // Check if itemData is an array
    if (is_array($itemData)) {
        // Build the SQL query
        $sql = "INSERT INTO item (item_desc , current_amount, required_amount) VALUES (?, ?, ?)";

        // Prepare the statement
        $stmt = $db->prepare($sql);

        if ($stmt) {
            // Loop through the itemData array and insert data into the database
            foreach ($itemData as $item) {
                $item_description = $item['name'];
                $current_amount = $item['amount'];
                $required_amount = $item['quantity'];

                // Bind parameters
                $stmt->bind_param("sii", $name, $amount, $quantity);

                // Execute the prepared statement
                if ($stmt->execute()) {
                    echo "Data inserted successfully for item: $name\n";
                } else {
                    echo "Error inserting data for item: $name\n";
                }
            }

            // Close the prepared statement
            $stmt->close();
        } else {
            echo "Statement preparation failed: " . $db->error;
        }

    } else {
        echo "Invalid input data. Expected an array.";
    }

    // Close the database connection
    $db->close();
}
?>
