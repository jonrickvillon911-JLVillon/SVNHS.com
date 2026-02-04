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
                    ➕ Add Stall
                </button>
            </div>
        </div>

<!-- Scrollable Table Container -->
<div class="table-container">
    <table id="stallTable">
        <thead>
            <tr>
                <th>Store Code</th>
                <th>Store</th>
                <th>Owner</th>
                <th>Picture</th>
                <th>Open</th>
                <th>Contact #</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Fetch stalls
            $sql = "SELECT store_code, store_name, owner_name, picture, open_hours, contact_number, remarks FROM stalls";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['store_code']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['store_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['owner_name']) . "</td>";
                    echo "<td><img src='" . htmlspecialchars($row['picture']) . "' width='50' height='50' style='border-radius:8px; object-fit:cover;' alt='Store'></td>";
                    echo "<td>" . htmlspecialchars($row['open_hours']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['contact_number']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['remarks']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No stalls found.</td></tr>";
            }

            $conn->close();
            ?>
        </tbody>
    </table>
</div>
    </div>
</div>    </div>
</div>

<!-- Modal -->
<div id="StallModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('StallModal')">&times;</span>
        <h2>Add New Stall</h2>
        <form method="POST" action="Budgetarian_AddStall.php" enctype="multipart/form-data">
            <input type="Hidden"name="User"          placeholder="Store Code" value="<?php echo$User?>"required>
            <input type="text"  name="store_name" placeholder="Store Name" required><br>
            <input type="text"  name="owner_name" placeholder="Owner Name" required><br>
            <input type="file"  name="picture" required><br>
            <input type="text"  name="open_hours" placeholder="Open Hours" required><br>
            <input type="text"  name="contact_number" placeholder="Contact #" required><br>
            <textarea           name="remarks" placeholder="Remarks"></textarea><br>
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
