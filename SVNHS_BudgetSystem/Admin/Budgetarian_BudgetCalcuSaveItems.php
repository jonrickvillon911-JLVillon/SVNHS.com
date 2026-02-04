<?php
include("db.php");

// Decode JSON input
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['items']) || count($data['items']) == 0) {
    echo "No items received.";
    exit;
}

$customer = isset($data['customer']) ? mysql_real_escape_string($data['customer']) : "Unknown";
$budget = floatval($data['budget']);
$items = $data['items'];
$date = date("Y-m-d H:i:s");

// Generate unique request ID
$Request_ID = "REQ-" . date("YmdHis");
//Total Cost of all in cart
    $total_cost = 0;
    foreach ($items as $item) {
        $total_cost += floatval(str_replace(',', '', $item['total']));
    }
// Save main request info
    $queryRequest = "INSERT INTO budgetarian_save_customer (Request_ID, Customer, Budget, Total_Cost, Request_Date, Status)
                    VALUES ('$Request_ID', '$customer', '$budget', '$total_cost', '$date', 'In-Cart')";
    if (!mysql_query($queryRequest)) {
        die("Error saving request: " . mysql_error());
    }


// Save each item
$SavedCount = 0;
$FailedCount = 0;
$errors = array();

foreach ($items as $item) {
    $code = mysql_real_escape_string($item['code']);
    $category = mysql_real_escape_string($item['category']);
    $product = mysql_real_escape_string($item['product']);
    $quantity = floatval($item['quantity']);
    $unit = mysql_real_escape_string($item['unit']);
    $price = floatval(str_replace(',', '', $item['price']));
    $total = floatval(str_replace(',', '', $item['total']));

    $query = "INSERT INTO budgetarian_save_items 
              (Request_ID, Product_Code, Product_Category, Product_Name, Quantity, Unit, Price, Total, Status)
              VALUES 
              ('$Request_ID', '$code', '$category', '$product', '$quantity', '$unit', '$price', '$total', 'In-Cart')";

    if (mysql_query($query)) {
        $SavedCount++;
    } else {
        $FailedCount++;
        $errors[] = mysql_error();
    }
}

echo "✅ Customer: $customer — $SavedCount item(s) saved under Request ID $Request_ID.";
if ($FailedCount > 0) {
    echo " ❌ $FailedCount failed. Errors: " . implode(" | ", $errors);
}
?>
