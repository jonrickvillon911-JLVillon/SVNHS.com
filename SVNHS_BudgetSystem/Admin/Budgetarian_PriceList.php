<?php
include("Budgetarian_MenuPage.php");
?>
<style>
/* Style all textboxes, file input, and textarea inside the modal */
#StallModal input[type="text"],
#StallModal input[type="file"],
#StallModal textarea {
    width: 100%;
    padding: 3px 3px;
    margin: 3px 0 5px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 12px;
    font-family: "Segoe UI", Arial, sans-serif;
    box-sizing: border-box;
    transition: 0.2s ease-in-out;
}

/* Focus effect */
#StallModal input[type="text"]:focus,
#StallModal input[type="file"]:focus,
#StallModal textarea:focus {
    border-color: #27ae60;
    outline: none;
    box-shadow: 0 0 5px rgba(39, 174, 96, 0.3);
}

/* Textarea resize control */
#StallModal textarea {
    resize: vertical; /* user can resize vertically only */
    min-height: 80px;
}
</style>

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
            <h2 style="margin:0;">Stalls</h2>
            
            <!-- Search + Add button -->
            <div style="display:flex; gap:10px; align-items:center;">
                <input type="text" id="searchInput" placeholder="Search stalls..."
                       style="padding:8px; border:1px solid #ccc; border-radius:5px; font-size:14px;">
                <button onclick="openStallModal('StallModal')"
                        style="padding:8px 15px; background:#27ae60; color:#fff; border:none; border-radius:5px; cursor:pointer;">
                    ➕ Add Product
                </button>
            </div>
        </div>

        <!-- Table -->
        <table id="ProdTable" style="width:100%; border-collapse:collapse; text-align:center; font-family:Arial, sans-serif; font-size:14px;">
            <thead style="background:#2ecc71; color:white;">
                <tr>
                    <th style="padding:10px; border:1px solid #ddd;">Product Code</th>
                    <th style="padding:10px; border:1px solid #ddd;">Category</th>
                    <th style="padding:10px; border:1px solid #ddd;">Product</th>
                    <th style="padding:10px; border:1px solid #ddd;">Store</th>
                    <th style="padding:10px; border:1px solid #ddd;">Unit</th>
                    <th style="padding:10px; border:1px solid #ddd;">Price</th>
                    <th style="padding:10px; border:1px solid #ddd;">Stock</th>
                    
                </tr>
            </thead>
            <tbody>
                <?php
                // Fetch Prod
                $sql = "SELECT Product_Code, Product_Category, Product_Name, Store_Code, Unit, Price, Balance FROM product";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td style='padding:10px; border:1px solid #ddd;'>" . htmlspecialchars($row['Product_Code']) . "</td>";
                        echo "<td style='padding:10px; border:1px solid #ddd;'>" . htmlspecialchars($row['Product_Category']) . "</td>";
                        echo "<td style='padding:10px; border:1px solid #ddd;'>" . htmlspecialchars($row['Product_Name']) . "</td>";
                        echo "<td style='padding:10px; border:1px solid #ddd;'>" . htmlspecialchars($row['Store_Code']) . "</td>";
                        echo "<td style='padding:10px; border:1px solid #ddd;'>" . htmlspecialchars($row['Unit']) . "</td>";
                        echo "<td style='padding:10px; border:1px solid #ddd;'>" . htmlspecialchars($row['Price']) . "</td>";
                        echo "<td style='padding:10px; border:1px solid #ddd;'>" . htmlspecialchars($row['Balance']) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' style='padding:10px; border:1px solid #ddd;'>No product found.</td></tr>";
                }

                $conn->close();
                ?>
            </tbody>
        </table>

    </div>
</div>    </div>
</div>

<!-- Modal -->
<div id="StallModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('StallModal')">&times;</span>
                    <h2>Add New Product</h2>
                    <form method="POST" action="Budgetarian_AddProd.php" enctype="multipart/form-data">
                        <input type="Hidden"name="User"             placeholder="Store Code" value="<?php echo$User?>"required>
                        <input type="file" name="Product_Image" accept="image/*" required><br>
                        <input type="text"  name="Category"            placeholder="Category" required list="Category"><br>
                            <datalist id="Category">
                                <option>Vegetables</option>
                                <option>Fruits</option>
                                <option>Fish</option>
                                <option>Seafoods</option>
                                <option>Meat</option>
                                <option>Other</option>

                            </datalist>
                        <input type="text" name="store_name" placeholder="Store Name" required list="StoreList"><br>

                            <datalist id="StoreList">
                                <?php
    							include('../db.php'); // make sure connection is included here
                                $query = "SELECT * FROM stalls ORDER BY id ASC";
                                $result = mysqli_query($conn, $query) or die("Error in query: $query. " . mysqli_error($conn));
                                while ($row = mysqli_fetch_array($result)) {
                                    $store_code = htmlspecialchars($row['store_code']);
                                    $store_name = htmlspecialchars($row['store_name']);
                                    $Store = $store_code . " - " . $store_name;
                                    echo '<option value="' . $store_code . '">' . $store_name . '</option>';
                                }
                                ?>
                            </datalist>
                        <input type="text"  name="Product" placeholder="Product" required><br>
                        <input type="text"  name="Unit" placeholder="Unit" required><br>
                        <input type="text"  name="Price" placeholder="Price" required><br>
                        <input type="text"  name="Stock" placeholder="Stock" required><br>
                        <textarea           name="Remarks" placeholder="Remarks"></textarea><br>
                        <button type="submit" style="padding:10px 20px; background:#27ae60; color:white; border:none; border-radius:5px; cursor:pointer;">
                            Save
                        </button>
                    </form>
    </div>
</div>

<!-- Scripts -->
<script>
    // Modal functions
    function openStallModal(id) {
        document.getElementById(id).style.display = "block";
    }
    function closeModal(id) {
        document.getElementById(id).style.display = "none";
    }
    window.onclick = function(event) {
        let modal = document.getElementById("StallModal");
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }

    // Live search
    document.getElementById("searchInput").addEventListener("keyup", function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll("#stallTable tbody tr");
        rows.forEach(row => {
            let text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? "" : "none";
        });
    });
</script>
<?php include("../Footer.php"); ?>
</body>
</html>
