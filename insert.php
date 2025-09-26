<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ChainLedgerDB";

// Connect
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = ""; // For success or error messages

// Insert data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['date'];
    $amount = $_POST['amount'];

    $sql = "INSERT INTO transactions (date, amount) VALUES ('$date', '$amount')";
    if ($conn->query($sql) === TRUE) {
        $message = "✅ Entry added successfully!";
    } else {
        $message = "❌ Error: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Transaction</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h2 {
            color: #333;
        }
        form {
            background: #f9f9f9;
            padding: 15px;
            border: 1px solid #ccc;
            width: 300px;
            border-radius: 5px;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input[type="date"],
        input[type="number"] {
            width: 95%;
            padding: 6px;
            margin-top: 5px;
        }
        input[type="submit"] {
            margin-top: 15px;
            padding: 8px 15px;
            background: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }
        input[type="submit"]:hover {
            background: #45a049;
        }
        .message {
            margin-top: 15px;
            font-weight: bold;
        }
        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #007BFF;
        }
    </style>
</head>
<body>

<h2>Add New Transaction</h2>

<form method="post" action="">
    <label for="date">Date:</label>
    <input type="date" name="date" required>

    <label for="amount">Amount:</label>
    <input type="number" step="0.01" name="amount" required>

    <input type="submit" value="Add Entry">
</form>

<div class="message">
    <?php echo $message; ?>
</div>

<a href="read.php">📋 View Transactions</a>

</body>
</html>
