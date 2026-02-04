<?php
include('../db.php');

// Get total stalls for code generation
$sql = "SELECT COUNT(*) AS total FROM stalls";
$result = $conn->query($sql);

if ($row = $result->fetch_assoc()) {
    $CountallStalls = $row['total'];
}

$StallCount = sprintf("ST%03d", $CountallStalls + 1);

// Form data
$User           = $_POST['User'];
$store_code     = $StallCount;
$store_name     = $_POST['store_name'];
$owner_name     = $_POST['owner_name'];
$open_hours     = $_POST['open_hours'];
$contact_number = $_POST['contact_number'];
$remarks        = $_POST['remarks'];

// --- ✅ Handle Image Upload ---
$target_dir = "../Image/Stalls/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true); // create folder if not exist
}

$picture = "";

if (!empty($_FILES["picture"]["name"])) {
    $file_name = basename($_FILES["picture"]["name"]);
    $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
    $new_filename = uniqid("stall_", true) . '.' . $file_ext; // unique filename
    $target_file = $target_dir . $new_filename;

    // Move uploaded file to folder
    if (move_uploaded_file($_FILES["picture"]["tmp_name"], $target_file)) {
        $picture = "../Image/Stalls/" . $new_filename; // relative path to save in DB
    } else {
        echo "⚠️ Error uploading file.";
        exit();
    }
} else {
    $picture = ""; // or default image path
}

// --- ✅ Insert into Database ---
$sql = "INSERT INTO stalls (store_code, store_name, owner_name, picture, open_hours, contact_number, remarks) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssss", $store_code, $store_name, $owner_name, $picture, $open_hours, $contact_number, $remarks);

if ($stmt->execute()) {
    header("Location: Budgetarian_Stalls.php?User=$User&success=1");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
