<?php
//include("Main_page.php");
$User = $_POST['User']; 
$Client = $_POST['name']; 
$budget = $_POST['budget']; 
$Links = "Budget=".$budget."&Client=".$Client."&User=".$User;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Budgetarian Home</title>
<style>
/* ========== Base Reset ========== */
body {
  margin: 0;
  font-family: "Century Gothic", sans-serif;
  background: #f4f6f7;
}

/* ========== Budget App Container ========== */
.budget-app {
  width: 95%;
  max-width: 800px;
  background: linear-gradient(
      rgba(46, 204, 113, 0.9),
      rgba(39, 174, 96, 0.9)
  );
  border-radius: 20px;
  padding: 20px;
  color: #fff;
  box-shadow: 0 8px 25px rgba(0,0,0,0.25);
  margin: 20px auto;
  position: relative;
  text-align: center;
}

/* ========== Logo ========== */
.logo img {
  width: 80px;
  display: block;
  margin: 0 auto 10px;
}
.logo {
  font-size: 16px;
  line-height: 1.6;
}

/* ========== Menu Grid ========== */
.menu-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
  gap: 15px;
  margin-top: 20px;
}

.menu-card {
  background: #fff;
  color: #2c3e50;
  border-radius: 15px;
  padding: 20px 10px;
  text-align: center;
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  transition: 0.3s;
  cursor: pointer;
}
.menu-card:hover {
  transform: scale(1.05);
}
.menu-card img {
  width: 50px;
  margin-bottom: 10px;
}
.menu-card h3 {
  font-size: 15px;
  margin: 0;
  font-weight: bold;
}

/* Full-width card for Recipes */
.menu-card.full {
  grid-column: span 2;
}

/* ========== Bottom Navigation ========== */
.bottom-nav {
  position: fixed;
  bottom: 0;
  left: 0;
  width: 100%;
  display: flex;
  justify-content: space-around;
  align-items: center;
  padding: 10px 0;
  background: #145a32;
  border-radius: 15px 15px 0 0;
  box-shadow: 0 -3px 10px rgba(0,0,0,0.2);
}

.bottom-nav a {
  color: #fff;
  text-decoration: none;
  font-size: 14px;
  flex: 1;
  text-align: center;
  padding: 8px 0;
}

.bottom-nav a.active {
  font-weight: bold;
  border-top: 3px solid yellow;
}

/* ========== Responsive Adjustments ========== */

/* Phones */
@media (max-width: 600px) {
  .budget-app {
    width: 95%;
    padding: 15px;
  }
  .menu-card img {
    width: 40px;
  }
  .menu-card h3 {
    font-size: 13px;
  }
  .logo img {
    width: 60px;
  }
  .logo {
    font-size: 14px;
  }
}

/* Tablets */
@media (min-width: 601px) and (max-width: 992px) {
  .menu-grid {
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  }
  .logo img {
    width: 70px;
  }
  .menu-card h3 {
    font-size: 14px;
  }
}

/* Desktop */
@media (min-width: 993px) {
  .menu-grid {
    grid-template-columns: repeat(3, 1fr);
  }
  .menu-card h3 {
    font-size: 16px;
  }
}
</style>
</head>
<body>

<div class="budget-app">
  <div class="logo">
    <img src="../Image/CashYa App Logo.png" alt="Budget Logo">
    <strong>Customer:</strong> <?php echo htmlspecialchars($Client); ?><br>
    <strong>Budget:</strong> ₱<?php echo number_format($budget, 2); ?>
  </div>

  <div class="menu-grid">
    <div class="menu-card" onclick="window.location.href='Budgetarian_PriceList.php?<?php echo $Links; ?>'">
      <img src="../Image/Icon_Product.gif" alt="">
      <h3>Product List</h3>
    </div>
    <div class="menu-card" onclick="window.location.href='Budgetarian_Stalls.php?<?php echo $Links; ?>'">
      <img src="../Image/Icon_Stalls.gif" alt="">
      <h3>Stalls</h3>
    </div>
    <div class="menu-card" onclick="window.location.href='Budgetarian_BudgetCalcu.php?<?php echo $Links; ?>'">
      <img src="../Image/Icon_Calcu.gif" alt="">
      <h3>Budget Calculator</h3>
    </div>
    <div class="menu-card" onclick="window.location.href='Budgetarian_CustomerList.php?<?php echo $Links; ?>'">
      <img src="../Image/Icon_Cart.gif" alt="">
      <h3>My Cart</h3>
    </div>
    <div class="menu-card full">
      <img src="https://cdn-icons-png.flaticon.com/512/2917/2917995.png" alt="">
      <h3>Recipes</h3>
    </div>
  </div>
</div>

<!-- Bottom Navigation -->
<div class="bottom-nav">
  <a href="#" class="active">Home</a>
  <a href="#">About</a>
  <a href="../index.php">Logout</a>
</div>

<?php include("Footer.php"); ?>
</body>
</html>
