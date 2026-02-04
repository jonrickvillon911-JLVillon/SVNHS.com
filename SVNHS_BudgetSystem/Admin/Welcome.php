<?php
    error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$Dashboard = "Welcome ";
include("Main_page.php");
?>

<!-- Content Area -->
<div class="content">
    <div class="white-box">
        <div class="card-grid">
            <div class="card">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="">
                <h3>Mission</h3>
            </div>
            <div class="card">
                <img src="https://cdn-icons-png.flaticon.com/512/1828/1828884.png" alt="">
                <h3>Vision</h3>
            </div>
            <div class="card">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135810.png" alt="">
                <h3>Faculty</h3>
            </div>
            <div class="card">
                <img src="https://cdn-icons-png.flaticon.com/512/1828/1828919.png" alt="">
                <h3>About</h3>
            </div>
            <div class="card" onclick="goToBudgetarian()">
                <img src="../Image/CashYa App Logo.png" alt="">
                <h3>Budgetarian App</h3>
            </div>
            <div class="card">
                <img src="https://cdn-icons-png.flaticon.com/512/747/747310.png" alt="">
                <h3>Events</h3>
            </div>
            <div class="card">
                <img src="https://cdn-icons-png.flaticon.com/512/3524/3524636.png" alt="">
                <h3>Settings</h3>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="budgetModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('budgetModal')">&times;</span>
        <h2>Budgetarian App</h2>
        <p>Please input your budget.</p>

        <!-- Budget Form -->
        <form method="POST" action="Budgetarian_Home.php?<?php echo $Links?>">
            <input type="Hidden" name="User" placeholder="User" required Value="<?php echo $Users?>"
                style="width: 80%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px;">
            <input type="Text" name="Client" placeholder="Name" required Value=""
                style="width: 80%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px;">
            <input type="number" name="budget" placeholder="Enter amount" required
                style="width: 80%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px;">
            <br>
            <button type="submit" 
                    style="padding: 10px 20px; background: #2a5298; color: white; border: none; border-radius: 5px; cursor: pointer;">
                Submit
            </button>
        </form>
    </div>
</div>

<!-- Modal Script -->
<script>
    function openModal(id) {
        document.getElementById(id).style.display = "block";
    }

    function closeModal(id) {
        document.getElementById(id).style.display = "none";
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        let modal = document.getElementById("budgetModal");
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
</script>
<script>
function goToBudgetarian() {
    // Example: you can dynamically pass user and budget if needed
    const client = encodeURIComponent("<?php echo $_SESSION['username']; ?>");
    const budget = 120000; // You can adjust this value or get it dynamically

    window.location.href = `Budgetarian_Home.php?<?php echo $Links?>`;
}
</script>
<?php include("../Footer.php"); ?>
</body>
</html>
