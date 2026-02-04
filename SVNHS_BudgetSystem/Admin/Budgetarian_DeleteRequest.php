<?php
include("db.php");
$Request_ID = mysql_real_escape_string($_POST['Request_ID']);
$query = "UPDATE budgetarian_save_customer SET Status='Deleted' WHERE Request_ID='$Request_ID'";
if (mysql_query($query)) {
    echo "Request ID $Request_ID marked as Deleted.";
} else {
    echo "Error updating request: " . mysql_error();
}
?>
