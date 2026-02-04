<?php
include("Budgetarian_MenuPage.php");

$client = isset($_GET['Client']) ? $_GET['Client'] : '';
$budget = 0;

// ✅ Try to get latest budget from database
$query = "SELECT Budget FROM budgetarian_save_customer 
          WHERE Customer = '$client'
          ORDER BY Request_Date DESC LIMIT 1";
$result = $conn->query($query);

if ($result && $row = $result->fetch_assoc()) {
    $budget = $row['Budget'];
} else {
    // If not found, fallback to GET parameter
    $budget = isset($_GET['Budget']) ? floatval($_GET['Budget']) : 0;
}

$Links = "Budget=" . $budget . "&Client=" . urlencode($client);
?>
<style>
        /* Two-part layout Modal */
    .two-partitionmodal {
        display: flex;
        width: 100%;
        height: 100%;
        min-height: 500px; /* adjust as needed */
    }

    /* Left side (20%) */
    .left-panelmodal {
        width: 75%;
        background: rgba(168, 100, 100, 0.33); /* low opacity box */
        padding: 20px 10px;
        border-radius: 10px 0 0 10px;
    }

    /* Right side (80%) */
    .right-panelmodal {
        width: 25%;
        background: #70a085ff;
        border-radius: 0 10px 10px 0;
        padding: 20px;
    }
    /* Input styling */
    #CategoryInput {
        width: 250px;
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
        margin-bottom: 10px;
        box-shadow: inset 0 1px 4px rgba(0,0,0,0.1);
    }

    /* Table styling */
    #ProdTable {
        width: 100%;
        border-collapse: collapse;
        font-family: Arial, sans-serif;
        font-size: 14px;
        text-align: center;
        margin-top: 15px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
    #ProdTable th {
        background: #27ae60;
        color: white;
        padding: 10px;
        border: 1px solid #ddd;
    }
    #ProdTable td {
        padding: 5px;
        border: 1px solid #ddd;
    }
    #ProdTable tr:nth-child(even) {
        background: #f9f9f9;
    }
    #ProdTable tr:hover {
        background: #d1f0d1;
        cursor: pointer;
    }
    </style>
<div class="two-partitionmodal">
    <div class="left-panelmodal" id="detailsPanel">
        <button onclick="openProdModal('ProdModal')"
            style="padding:8px 15px; background:#27ae60; color:#fff; border:none; border-radius:5px; cursor:pointer;">
            ➕ Add item
        </button>
            
            <input type="HIdden" id="searchInput" Name="Client" value="<?php echo $Client?>" style="padding:8px; border:1px solid #ccc; border-radius:5px; font-size:14px;" readonly>

        <!-- Scrollable table container -->
        <div id="productDetails" style="margin-top:20px; font-family:Arial, sans-serif; font-size:14px; 
            max-height:400px; overflow-y:auto; border:1px solid #ccc; border-radius:6px;">

            <table id="purchaseTable" style="width:100%; border-collapse:collapse; text-align:center; 
                box-shadow:0 2px 6px rgba(0,0,0,0.15);">
                <thead>
                    <tr style="background:#27ae60; color:#fff; position:sticky; top:0;">
                        <th style="border:1px solid #ddd; padding:8px;">Code</th>
                        <th style="border:1px solid #ddd; padding:8px;">Category</th>
                        <th style="border:1px solid #ddd; padding:8px;">Product</th>
                        <th style="border:1px solid #ddd; padding:8px;">Quantity</th>
                        <th style="border:1px solid #ddd; padding:8px;">Unit</th>
                        <th style="border:1px solid #ddd; padding:8px;">Price</th>
                        <th style="border:1px solid #ddd; padding:8px;">Total</th>
                        <th style="border:1px solid #ddd; padding:8px;">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot>
                    <tr style="background:#f1f1f1; font-weight:bold;">
                        <td colspan="6" style="text-align:right; padding:8px; border:1px solid #ddd;">Grand Total:</td>
                        <td id="grandTotal" style="padding:8px; border:1px solid #ddd;">0.00</td>
                        <td></td>
                    </tr>
                    <tr style="background:#f1f1f1; font-weight:bold;">
                        <td colspan="6" style="text-align:right; padding:8px; border:1px solid #ddd;">Budget:</td>
                        <td id="budget" style="padding:8px; border:1px solid #ddd;"><?php echo Number_Format($budget,2)?></td>
                        <td></td>
                    </tr>
                    <tr style="background:#f1f1f1; font-weight:bold;">
                        <td colspan="6" style="text-align:right; padding:8px; border:1px solid #ddd;">Balance:</td>
                        <td id="balance" style="padding:8px; border:1px solid #ddd;"><?php echo Number_Format($budget,2)?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- ✅ Submit Button -->
        <div style="text-align:right; margin-top:15px;">
            <button id="submitBtn" 
                style="background:#3498db; color:#fff; border:none; padding:10px 20px; 
                border-radius:5px; font-size:14px; cursor:pointer;">
                💾 Submit
            </button>
        </div>

        <div id="submitMessage" style="margin-top:10px; font-weight:bold; color:green;"></div>
    </div>

    <div class="right-panelmodal">Customer: <?php echo $Client?></div>
</div>

<!-- Modal -->
            <div id="ProdModal" class="modal">
                <div class="modal-content">
                    <span class="close" onclick="closeModal('ProdModal')">&times;</span>
                    <h2>Add New Item</h2>
                    
                        
                    <input type="text" id="searchInput" placeholder="Search Product..."
                       style="padding:8px; border:1px solid #ccc; border-radius:5px; font-size:14px;">
                        <table id="ProdTable">
                            <thead>
                                <tr>
                                    <th>Product Code</th>
                                    <th>Category</th>
                                    <th>Product</th>
                                    <th>Store</th>
                                    <th>Unit</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Action</th> <!-- new column -->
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
                                            echo "<td><button class='add-btn' style='background:#27ae60;color:#fff;border:none;padding:5px 10px;border-radius:5px;cursor:pointer;'>Add</button></td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='8'>No product found.</td></tr>";
                                    }
                                ?>
                            </tbody>
                        </table>

                        <div id="warning" style="margin-top:10px; color:red; font-weight:bold;"></div>
                </div>
            </div>

<!-- Scripts -->
    <script>
        // Modal functions
            function openProdModal(id) {
                document.getElementById(id).style.display = "block";
            }
            function closeModal(id) {
                document.getElementById(id).style.display = "none";
            }
            window.onclick = function(event) {
                let modal = document.getElementById("ProdModal");
                if (event.target == modal) {
                    modal.style.display = "none";
                }
            }

        // Live search
            document.getElementById("searchInput").addEventListener("keyup", function() {
                let filter = this.value.toLowerCase();
                let rows = document.querySelectorAll("#ProdTable tbody tr");
                rows.forEach(row => {
                    let text = row.textContent.toLowerCase();
                    row.style.display = text.includes(filter) ? "" : "none";
                });
            });
 // Attach dblclick event to table rows
let budgetText = document.getElementById("budget").innerText; 
let budget = parseFloat(budgetText.replace(/,/g, ""));        

// Attach click event to "Add" buttons instead of dblclick on row
document.querySelectorAll(".add-btn").forEach(btn => {
    btn.addEventListener("click", function() {
        let row = this.closest("tr");
        let cells = row.querySelectorAll("td");

        let productCode   = cells[0].innerText;
        let category      = cells[1].innerText;
        let productName   = cells[2].innerText;
        let unit          = cells[4].innerText;
        let price         = parseFloat(cells[5].innerText) || 0;

        let qty = prompt("Enter quantity for " + productName + ":");
        qty = parseFloat(qty);
        if (isNaN(qty) || qty <= 0) return;

        let total = qty * price;

        let currentTotal = getGrandTotal();
        if ((currentTotal + total) > budget) {
            document.getElementById("warning").innerText =
                "❌ Balance is 0 or negative. Cannot add this item!";
            return;
        } else {
            document.getElementById("warning").innerText = "";
        }

        let tbody = document.querySelector("#purchaseTable tbody");
        let newRow = document.createElement("tr");
        newRow.innerHTML = `
            <td style="border:1px solid #ddd; padding:1px;">${productCode}</td>
            <td style="border:1px solid #ddd; padding:1px;">${category}</td>
            <td style="border:1px solid #ddd; padding:1px;">${productName}</td>
            <td style="border:1px solid #ddd; padding:1px;">${qty}</td>
            <td style="border:1px solid #ddd; padding:1px;">${unit}</td>
            <td style="border:1px solid #ddd; padding:1px;">${price.toLocaleString(undefined,{minimumFractionDigits:2})}</td>
            <td style="border:1px solid #ddd; padding:1px;">${total.toLocaleString(undefined,{minimumFractionDigits:2})}</td>
            <td style="border:1px solid #ddd; padding:1px;">
                <button onclick="deleteRow(this)" style="background:red;color:white;border:none;padding:4px 8px;cursor:pointer;border-radius:4px;">Delete</button>
            </td>
        `;
        tbody.appendChild(newRow);
        updateSummary();
        closeModal('ProdModal');
    });
});

function getGrandTotal() {
    let sum = 0;
    document.querySelectorAll("#purchaseTable tbody tr").forEach(row => {
        let val = row.cells[6].innerText.replace(/,/g, ""); // remove commas
        sum += parseFloat(val) || 0;
    });
    return sum;
}

function updateSummary() {
    let total = getGrandTotal();
    let balance = budget - total;

    document.getElementById("grandTotal").innerText = total.toLocaleString(undefined,{minimumFractionDigits:2});
    document.getElementById("budget").innerText = budget.toLocaleString(undefined,{minimumFractionDigits:2});
    document.getElementById("balance").innerText = balance.toLocaleString(undefined,{minimumFractionDigits:2});

    if (balance <= 0) {
        document.getElementById("warning").innerText = "⚠️ Your balance is 0 or negative!";
    } else {
        document.getElementById("warning").innerText = "";
    }
}

function deleteRow(btn) {
    let row = btn.closest("tr");
    row.remove();
    updateSummary();
}
// Handle Submit Button
document.getElementById("submitBtn").addEventListener("click", function() {
    let rows = document.querySelectorAll("#purchaseTable tbody tr");
    if (rows.length === 0) {
        alert("Please add at least one item before submitting.");
        return;
    }

    let customer = "<?php echo $Client; ?>";
    let items = [];
    rows.forEach(row => {
        items.push({
            code: row.cells[0].innerText,
            category: row.cells[1].innerText,
            product: row.cells[2].innerText,
            quantity: row.cells[3].innerText,
            unit: row.cells[4].innerText,
            price: row.cells[5].innerText,
            total: row.cells[6].innerText
        });
    });

    fetch("Budgetarian_BudgetCalcuSaveItems.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            customer: customer,
            items: items,
            budget: budget
        })
    })
    .then(response => response.text())
    .then(data => {
        const msgBox = document.getElementById("submitMessage");
        msgBox.style.color = "green";
        msgBox.innerText = data;

        // ✅ Deduct the spent total from budget
        let totalSpent = getGrandTotal();
        budget -= totalSpent;

        // ✅ Update display
        document.getElementById("grandTotal").innerText = "0.00";
        document.getElementById("budget").innerText = budget.toLocaleString(undefined,{minimumFractionDigits:2});
        document.getElementById("balance").innerText = budget.toLocaleString(undefined,{minimumFractionDigits:2});

        // ✅ Clear the purchase table
        document.querySelector("#purchaseTable tbody").innerHTML = "";

        // ✅ Update balance in DB
        fetch("Budgetarian_UpdateBalance.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "customer=" + encodeURIComponent(customer) + "&balance=" + budget
        });

        // ✅ Change URL with new balance (without reloading)
        const newUrl = `https://svhnspalawan.42web.io/SVNHS_BudgetSystem/Budgetarian/Budgetarian_BudgetCalcu.php?Budget=${budget.toFixed(2)}&Client=${encodeURIComponent(customer)}`;
        window.history.replaceState(null, "", newUrl);

        // ✅ Auto-hide success message after 20 seconds
        setTimeout(() => {
            msgBox.innerText = "";
        }, 5000);
    })
    .catch(error => {
        const msgBox = document.getElementById("submitMessage");
        msgBox.style.color = "red";
        msgBox.innerText = "❌ Error: " + error;
    });
});


    </script>
    </div></div></div></div>
<?php include("../Footer.php"); ?>
</body>
</html>