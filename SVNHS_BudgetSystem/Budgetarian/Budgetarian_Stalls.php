<?php
include("Budgetarian_MenuPage.php");
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
    <h2 style="margin:0;">Stalls</h2>
    
    <!-- Search box -->
    <div style="display:flex; gap:10px; align-items:center;">
        <input type="text" id="searchInput" placeholder="Search stalls..."
               style="padding:8px; border:1px solid #ccc; border-radius:5px; font-size:14px;">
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

<!-- Search Filter -->
<script>
document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#stallTable tbody tr");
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

<!-- ✅ CSS -->
