<?php
// Show errors for debugging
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

// If form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $date = $_POST['date'];
    $amount = $_POST['amount'];

    $sql = "UPDATE transactions SET date='$date', amount='$amount' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "✅ Record updated successfully! <a href='read.php'>Back to Transactions</a>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
    exit();
}

// Get ID from URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM transactions WHERE id=$id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "❌ Record not found.";
        exit();
    }
} else {
    echo "❌ No ID provided.";
    exit();
}
?>

<h2>Edit Transaction</h2>
<form method="POST" action="update.php">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    <label>Date:</label><br>
    <input type="date" name="date" value="<?php echo $row['date']; ?>" required><br><br>

    <label>Amount:</label><br>
    <input type="number" step="0.01" name="amount" value="<?php echo $row['amount']; ?>" required><br><br>

    <input type="submit" value="Update">
</form>
