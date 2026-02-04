<?php
include("../db.php"); // Make sure $conn = mysqli connection

header('Content-Type: text/plain'); // avoid JSON header confusion

// Decode JSON input
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['items']) || count($data['items']) == 0) {
    echo "No items received.";
    exit;
}

$customer = isset($data['customer']) ? mysqli_real_escape_string($conn, $data['customer']) : "Unknown";
$budget = floatval($data['budget']);
$items = $data['items'];
$date = date("Y-m-d H:i:s");

// Generate unique request ID
$Request_ID = "REQ-" . date("YmdHis");

// Total cost of all items
$total_cost = 0;
foreach ($items as $item) {
    $total_cost += floatval(str_replace(',', '', $item['total']));
}

// Save main request info
$queryRequest = "INSERT INTO budgetarian_save_customer 
(Request_ID, Customer, Budget, Total_Cost, Request_Date, Status)
VALUES ('$Request_ID', '$customer', '$budget', '$total_cost', '$date', 'In-Cart')";

if (!mysqli_query($conn, $queryRequest)) {
    die("Error saving request: " . mysqli_error($conn));
}

// Save each item
$SavedCount = 0;
$FailedCount = 0;
$errors = array();

foreach ($items as $item) {
    $code = mysqli_real_escape_string($conn, $item['code']);
    $category = mysqli_real_escape_string($conn, $item['category']);
    $product = mysqli_real_escape_string($conn, $item['product']);
    $quantity = floatval($item['quantity']);
    $unit = mysqli_real_escape_string($conn, $item['unit']);
    $price = floatval(str_replace(',', '', $item['price']));
    $total = floatval(str_replace(',', '', $item['total']));

    $query = "INSERT INTO budgetarian_save_items 
    (Request_ID, Product_Code, Product_Category, Product_Name, Quantity, Unit, Price, Total, Status)
    VALUES 
    ('$Request_ID', '$code', '$category', '$product', '$quantity', '$unit', '$price', '$total', 'In-Cart')";

    if (mysqli_query($conn, $query)) {
        $SavedCount++;
    } else {
        $FailedCount++;
        $errors[] = mysqli_error($conn);
    }
}

echo "✅ Customer: $customer — $SavedCount item(s) saved under Request ID $Request_ID.";
if ($FailedCount > 0) {
    echo " ❌ $FailedCount failed. Errors: " . implode(" | ", $errors);
}
?>
