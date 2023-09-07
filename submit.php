<?php
// getting all values from the HTML form
if(isset($_POST['submit']))
{
    $empID = $_POST['emp_id'];
    $empName = $_POST['emp_name'];
    $designation = $_POST['emp_designation'];
    $empDivision = $_POST['emp_div'];
    $date = $_POST['date'];
    $DeviceType = $_POST['device_type'];
    $serialNo = $_POST['device_serial'];
    $Issue = $_POST['issue'];
}

// database details
$host = "localhost";
$username = "root";
$password = "";
$dbname = "sampledb";

// creating a connection
$con = mysqli_connect($host, $username, $password, $dbname);

// to ensure that the connection is made
if (!$con)
{
    die("Connection failed!" . mysqli_connect_error());
}

// using sql to create a data entry query
$sql = "INSERT INTO contactform_entries (id, fname, lname, email) VALUES ('0', '$fname', '$lname', '$email')";

// send query to the database to add values and confirm if successful
$rs = mysqli_query($con, $sql);
if($rs)
{
    echo "Entries added!";
}

// close connection
mysqli_close($con);

?>