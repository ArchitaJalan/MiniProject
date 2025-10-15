<?php
// Database connection details
$servername = "localhost";  // Usually 'localhost'
$username = "root";         // Your MySQL username
$password = "";             // Your MySQL password (leave empty if using XAMPP)
$dbname = "blood_bank";     // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get state and district from the URL
$state = $_GET['state'];
$district = $_GET['district'];

// Query the blood_stock table
$sql = "SELECT blood_group, units_available 
        FROM blood_stock 
        WHERE state='$state' AND district='$district'";

$result = $conn->query($sql);

// Display results in a table
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='8'>
            <tr><th>Blood Group</th><th>Units Available</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr><td>" . $row["blood_group"]. "</td><td>" . $row["units_available"]. "</td></tr>";
    }
    echo "</table>";
} else {
    echo "No blood stock available for this district.";
}

// Close connection
$conn->close();
?>
