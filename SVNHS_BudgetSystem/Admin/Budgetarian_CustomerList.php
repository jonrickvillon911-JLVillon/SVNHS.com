<?php
include("Budgetarian_MenuPage.php");
include("db.php");
?>
<style>
/* Textboxes & Textarea */
#PayModal input[type="text"],
#PayModal input[type="file"],
#PayModal textarea {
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
#PayModal textarea {
    resize: vertical;
    min-height: 80px;
}
#PayModal input:focus,
#PayModal textarea:focus {
    border-color: #27ae60;
    outline: none;
    box-shadow: 0 0 5px rgba(39,174,96,0.3);
}

/* Modal styling */
.modal {
    display: none;
    position: fixed;
    z-index: 999;
    padding-top: 80px;
    left: 0; top: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.4);
}
.modal-content {
    background: white;
    margin: auto;
    padding: 20px;
    border-radius: 8px;
    width: 80%;
    max-width: 700px;
}
.close {
    color: #aaa;
    float: right;
    font-size: 24px;
    cursor: pointer;
}
.close:hover { color: black; }
button.action {
    padding: 6px 12px;
    margin: 0 2px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 13px;
}
button.pay { background: #2ecc71; color: white; }
button.delete { background: #e74c3c; color: white; }
</style>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
    <h2 style="margin:0;">Customer Cart List</h2>
    <input type="text" id="searchInput" placeholder="Search customer..."
           style="padding:8px; border:1px solid #ccc; border-radius:5px; font-size:14px;">
</div>
<!-- Scrollable Table Container -->
<div class="table-container">
    <table id="stallTable">
    <thead style="background:#2ecc71; color:white;">
        <tr>
            <th style="padding:10px; border:1px solid #ddd; width:18%;">Option</th>
            <th style="padding:10px; border:1px solid #ddd; width:15%;">Cart ID <BR> Date</th>
            <th style="padding:10px; border:1px solid #ddd; width:20%;">Customer</th>
            <th style="padding:10px; border:1px solid #ddd; width:8%;">Budget</th>
            <th style="padding:10px; border:1px solid #ddd; width:8%;">Total Cost</th>
            <th style="padding:10px; border:1px solid #ddd; width:8%;">Status</th>
            <th style="padding:10px; border:1px solid #ddd; width:20%;">Remarks</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT Request_ID, Customer, Budget, Total_Cost, Status, Remarks, Request_Date FROM budgetarian_save_customer ORDER BY Request_Date DESC";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $id = htmlspecialchars($row['Request_ID']);
                $Customer = htmlspecialchars($row['Customer']);
                $Status = htmlspecialchars($row['Status']);
                $Request_Date = htmlspecialchars($row['Request_Date']);
                //$Request_Date = date("Y-m-d", strtotime($row['Request_Date']));
                    if($Status=="In-Cart"){
                        $Opacity = "";
                    }else{
                        $Opacity = " background-color:gray; opacity:0.5;";
                    }
                    
                echo "<tr>";
                echo "<td style='padding:5px; border:1px solid #ddd;".$Opacity."'>
                        <button class=\"action pay\" onclick=\"openPayModal('$id')\">💰 Pay</button>
                        <button class=\"action delete\" onclick=\"deleteRequest('$id')\">🗑️ Delete</button>
                      </td>";
                echo "<td style='padding:5px; border:1px solid #ddd;".$Opacity."'><font size=2px>$id <br> $Request_Date</font></td>";
                echo "<td style='padding:5px; border:1px solid #ddd;".$Opacity." text-align:left'>" . htmlspecialchars($row['Customer']) . "</td>";
                echo "<td style='padding:5px; border:1px solid #ddd;".$Opacity." text-align:Right'>" . number_format($row['Budget'], 2) . "</td>";
                echo "<td style='padding:5px; border:1px solid #ddd;".$Opacity." text-align:Right'>" . number_format($row['Total_Cost'], 2) . "</td>";
                echo "<td style='padding:5px; border:1px solid #ddd;".$Opacity."'>" . htmlspecialchars($row['Status']) . "</td>";
                echo "<td style='padding:5px; border:1px solid #ddd;".$Opacity."'>" . htmlspecialchars($row['Remarks']) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7' style='padding:10px; border:1px solid #ddd;'>No records found.</td></tr>";
        }

        $conn->close();
        ?>
    </tbody>
</table>
</div>
<!-- PAY MODAL -->
<div id="PayModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('PayModal')">&times;</span>
        <h2><?php echo $Customer?> Cart Details</h2>
        <div id="payDetails">Loading...</div>
    </div>
</div>

<script>
    function openPayModal(requestID) {
        const modal = document.getElementById("PayModal");
        modal.style.display = "block";
        document.getElementById("payDetails").innerHTML = "<p>Loading items...</p>";

        fetch("Budgetarian_LoadItems.php?Request_ID=" + requestID)
        .then(res => res.text())
        .then(html => document.getElementById("payDetails").innerHTML = html)
        .catch(() => document.getElementById("payDetails").innerHTML = "<p>Error loading items.</p>");
    }

    function closeModal(id) {
        document.getElementById(id).style.display = "none";
    }

    window.onclick = function(e) {
        const modal = document.getElementById("PayModal");
        if (e.target == modal) modal.style.display = "none";
    }

    function deleteRequest(requestID) {
        if (!confirm("Are you sure you want to delete this request?")) return;
        fetch("Budgetarian_DeleteRequest.php", {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: "Request_ID=" + encodeURIComponent(requestID)
        })
        .then(res => res.text())
        .then(response => {
            alert(response);
            location.reload();
        })
        .catch(() => alert("Error deleting request."));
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
</div></div></div></div>
<?php include("../Footer.php"); ?>
</body>
</html>
