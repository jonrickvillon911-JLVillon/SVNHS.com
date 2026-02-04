<?php
// require_once('../auth.php'); // enable if you need authentication
include('../db.php');

// Create folder if not exists
$uploadDir = "../Image/Product/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Count all products
$sql = "SELECT COUNT(*) AS total FROM product";
$result = $conn->query($sql);
if ($row = $result->fetch_assoc()) {
    $CountallProduct = $row['total'];
}

// Generate Product Code
$Year = date("Y");
$Month = date("m");
$Day = date("d");
$Category = $_POST['Category'];
$Categorys = strtoupper(substr($Category, 0, 2));
$CountallProduct = $CountallProduct + 1;
$CountallProduct = sprintf("%03d", $CountallProduct);
$CountallProduct = "PC" . $Year . $Categorys . $Month . $Day . $CountallProduct;

// Get form data
$User = $_POST['User'];
$Product_code = $CountallProduct;
$store_Code = $_POST['store_name'];
$Product = $_POST['Product'];
$Unit = $_POST['Unit'];
$Price = $_POST['Price'];
$Stock = $_POST['Stock'];
$Remarks = $_POST['Remarks'];

// --- Image Upload Section ---
$imageFileName = ""; // default empty
if (isset($_FILES['Product_Image']) && $_FILES['Product_Image']['error'] === UPLOAD_ERR_OK) {
    $imageTmpPath = $_FILES['Product_Image']['tmp_name'];
    $imageName = $_FILES['Product_Image']['name'];
    $imageExt = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));

    // Allowed image types
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
    if (in_array($imageExt, $allowedExtensions)) {
        // Rename image: e.g. PC2025XXMMDD001.jpg
        $imageFileName = $Product_code . "." . $imageExt;
        $destPath = $uploadDir . $imageFileName;

        if (move_uploaded_file($imageTmpPath, $destPath)) {
            // success
        } else {
            echo "Error uploading image file!";
        }
    } else {
        echo "Invalid image type. Allowed: jpg, jpeg, png, gif";
    }
}

// Insert into database
$sql = "INSERT INTO product (Product_Code, Product_Category, Store_Code, Product_Name, Unit, Price, Stock, Balance, Remarks, Images) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssssss", $Product_code, $Category, $store_Code, $Product, $Unit, $Price, $Stock, $Stock, $Remarks, $imageFileName);

if ($stmt->execute()) {
    //echo "New product added successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();

// Redirect back
header("Location: Budgetarian_PriceList.php?User=$User");
exit;
?>
