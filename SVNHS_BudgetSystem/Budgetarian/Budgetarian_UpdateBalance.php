<?php
include("../db.php");

$customer = isset($_POST['customer']) ? mysqli_real_escape_string($conn, $_POST['customer']) : '';
$balance = isset($_POST['balance']) ? floatval($_POST['balance']) : 0;

// Update the customer’s budget balance
$sql = "UPDATE budgetarian_save_customer 
        SET Budget = '$balance'
        WHERE Customer = '$customer'
        ORDER BY Request_Date DESC
        LIMIT 1";  // updates the latest record

if (mysqli_query($conn, $sql)) {
    echo "✅ Balance updated to ₱" . number_format($balance, 2);
} else {
    echo "❌ Error updating balance: " . mysqli_error($conn);
}
?>
