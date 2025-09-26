<?php
// Display all PHP errors for debugging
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

// Check if ID is passed in the URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // sanitize input

    // Delete query
    $sql = "DELETE FROM transactions WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        // Redirect back to the list after successful delete
        header("Location: read.php");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "No transaction ID provided.";
}

$conn->close();
?>
