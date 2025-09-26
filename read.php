<?php
// Display all PHP errors for easier debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ChainLedgerDB";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Select all entries from transactions table
$sql = "SELECT * FROM transactions ORDER BY id ASC";
$result = $conn->query($sql);

// Display entries
if ($result->num_rows > 0) {
    echo "<h2>Transactions List</h2>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr>
            <th>ID</th>
            <th>Date</th>
            <th>Amount</th>
            <th>Actions</th>
          </tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["id"]."</td>
                <td>".$row["date"]."</td>
                <td>".$row["amount"]."</td>
                <td>
                    <a href='update.php?id=".$row["id"]."'>Edit</a> | 
                    <a href='delete.php?id=".$row["id"]."' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No entries found";
}

$conn->close();
?>
