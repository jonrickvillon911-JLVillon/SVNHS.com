<?php
include("Main_page.php");
    //$User = $_POST['User']; // not hashed password
	$User = $_POST['User']; 

	$Links = "User=".$Users;

?>
    <style>
  /* Budget App Container */
.budget-app {
    width: 100%;
    background: linear-gradient(
        rgba(46, 204, 113, 0.85),
        rgba(39, 174, 96, 0.85)
    );
    border-radius: 10px;
    padding: 10px;
    color: #fff;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    position: relative;
    margin: auto;
    box-sizing: border-box;
}

/* Header Container */
.header-container {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap; /* allows wrapping on smaller screens */
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    padding: 3px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    margin: 20px auto;
    width: 95%;
    animation: fadeInDown 1s ease-in-out;
}

.logo-title {
    display: flex;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    text-align: center;
}

.app-logo {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    animation: bounceLogo 2s infinite ease-in-out;
    box-shadow: 0 0 15px rgba(255, 255, 255, 0.3);
}

.app-title {
    color: #fff;
    font-size: 2rem;
    font-family: "Showcard Gothic", "Poppins", sans-serif;
    text-shadow: 2px 2px 10px rgba(0,0,0,0.3);
    animation: glow 2s ease-in-out infinite alternate;
}

.tagline {
    display: block;
    font-size: 1rem;
    color: #ffe600;
    font-family: 'Century Gothic', sans-serif;
}

/* Search Box */
.search-box {
    margin: 15px auto;
    text-align: center;
    width: 90%;
    font-weight: bold;
}

/* Menu Grid */
.menu-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 15px;
    margin: 20px auto;
    width: 95%;
}

.menu-card {
    background: #fff;
    color: #2c3e50;
    border-radius: 15px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    transition: 0.3s;
    cursor: pointer;
}

.menu-card:hover {
    transform: translateY(-5px);
}

.menu-card img {
    width: 50px;
    margin-bottom: 1px;
}

.menu-card h3 {
    font-size: 14px;
    margin: 0;
}

/* Bottom Navigation */
.bottom-nav {
    position: relative;
    width: 100%;
    display: flex;
    justify-content: space-around;
    padding: 10px 0;
    background: #145a32;
    border-radius: 0 0 20px 20px;
    flex-wrap: wrap;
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

/* Animations */
@keyframes glow {
    0% { text-shadow: 0 0 5px #fff, 0 0 10px #00c3ff, 0 0 20px #0077ff; }
    100% { text-shadow: 0 0 10px #fff, 0 0 20px #00ffcc, 0 0 30px #00b3ff; }
}

@keyframes bounceLogo {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-8px); }
}

@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* 📱 Responsive Adjustments */
@media (max-width: 768px) {
    .app-title {
        font-size: 1.8rem;
    }
    .app-logo {
        width: 55px;
        height: 55px;
    }
    .menu-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .header-container {
        flex-direction: column;
        text-align: center;
    }
    .app-title {
        font-size: 1.5rem;
    }
    .menu-grid {
        grid-template-columns: 1fr;
    }
}


    </style>


        <div class="content">
            <div class="white-box">
        
                <div class="budget-app">
                    <!-- Logo -->
                    <!-- Header Section -->
                    <div class="header-container">
                        <div class="logo-title">
                            <img src="../Image/CashYa App Logo.png" alt="Budget Logo" class="app-logo">
                            <h1 class="app-title">CashYa <span class="tagline">Smart Budget Buddy 💸</span></h1>
                        </div>
                    </div>


                    <!-- Menu Grid -->
                        <div class="menu-grid">
                            <div class="menu-card" onclick="window.location.href='Budgetarian_PriceList.php?<?php echo $Links?>'">
                                <img src="../Image/Icon_Product.gif" alt="">
                                <h3>Product List</h3>
                            </div>
                            <div class="menu-card" onclick="window.location.href='Budgetarian_Stalls.php?<?php echo $Links?>'">
                                <img src="../Image/Icon_Stalls.gif" alt="">
                                <h3>Stalls</h3>
                            </div>
                            <div class="menu-card" onclick="window.location.href='Budgetarian_CustomerList.php?<?php echo $Links?>'">
                                <img src="../Image/Icon_Cart.gif" alt="">
                                <h3>Cart</h3>
                            </div>
                            <div class="menu-card full">
                                <img src="https://cdn-icons-png.flaticon.com/512/2917/2917995.png" alt="">
                                <h3>Recipes</h3>
                            </div>
                        </div>

                </div>
            </div>
        </div>

<?php include("../Footer.php"); ?>
</body>
</html>