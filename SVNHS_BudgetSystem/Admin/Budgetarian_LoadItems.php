<?php
include("db.php");

$Request_ID = mysql_real_escape_string($_GET['Request_ID']);

$result = mysql_query("SELECT * FROM budgetarian_save_items WHERE Request_ID='$Request_ID'") or die(mysql_error());

if (mysql_num_rows($result) == 0) {
    echo "<p>No items found for this cart.</p>";
    exit;
}

echo "<table style='width:100%; border-collapse:collapse; font-size:13px;'>
        <thead style='background:#27ae60; color:white;'>
            <tr>
                <th style='padding:8px; border:1px solid #ddd;'>Code</th>
                <th style='padding:8px; border:1px solid #ddd;'>Category</th>
                <th style='padding:8px; border:1px solid #ddd;'>Product</th>
                <th style='padding:8px; border:1px solid #ddd;'>Qty</th>
                <th style='padding:8px; border:1px solid #ddd;'>Unit</th>
                <th style='padding:8px; border:1px solid #ddd;'>Price</th>
                <th style='padding:8px; border:1px solid #ddd;'>Total</th>
            </tr>
        </thead>
        <tbody>";

while ($row = mysql_fetch_array($result)) {
    echo "<tr>
            <td style='padding:8px; border:1px solid #ddd;'>".htmlspecialchars($row['Product_Code'])."</td>
            <td style='padding:8px; border:1px solid #ddd;'>".htmlspecialchars($row['Product_Category'])."</td>
            <td style='padding:8px; border:1px solid #ddd;'>".htmlspecialchars($row['Product_Name'])."</td>
            <td style='padding:8px; border:1px solid #ddd;'>".$row['Quantity']."</td>
            <td style='padding:8px; border:1px solid #ddd;'>".htmlspecialchars($row['Unit'])."</td>
            <td style='padding:8px; border:1px solid #ddd;'>".number_format($row['Price'],2)."</td>
            <td style='padding:8px; border:1px solid #ddd;'>".number_format($row['Total'],2)."</td>
          </tr>";
}

echo "</tbody></table>";
?>