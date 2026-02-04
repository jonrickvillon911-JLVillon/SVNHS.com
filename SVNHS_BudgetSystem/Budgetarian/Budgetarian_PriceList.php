<?php
include("Budgetarian_MenuPage.php");
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
    <h2 style="margin:0;">Product List</h2>

    <!-- Search Box -->
    <div style="display:flex; gap:0px; align-items:center;">
        <input type="text" id="searchInput" placeholder="Search Product..."
               style="padding:8px; border:1px solid #ccc; border-radius:5px; font-size:14px;">
    </div>
</div>

<!-- Scrollable Table Container -->
<div class="table-container">
    <table id="StallTable">
        <thead>
            <tr>
                <th>Product Code</th>
                <th>Category</th>
                <th>Product</th>
                <th>Store</th>
                <th>Unit</th>
                <th>Price</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT Product_Code, Product_Category, Product_Name, Store_Code, Unit, Price, Balance FROM product";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['Product_Code']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Product_Category']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Product_Name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Store_Code']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Unit']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Price']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Balance']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No product found.</td></tr>";
            }

            $conn->close();
            ?>
        </tbody>
    </table>
</div>

<!-- Search Script -->
<script>
document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#StallTable tbody tr");
    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});
</script>
</div></div>
<?php include("../Footer.php"); ?>
</body>
</html>

<!-- ✅ CSS Styling -->

