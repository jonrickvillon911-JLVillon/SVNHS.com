<?php
include("../db.php"); //Budget=120&Client=JONRICK%20L.%20VILLON&User=&i=1
 $budget = $_GET['Budget'];
 $Client = $_GET['Client'];
 $Links = "Budget=".$budget."&Client=".$Client;
?>

<style>
    /* Basic modal background (hidden by default) */
.modal {
  display: none; /* Hidden initially */
  position: fixed;
  z-index: 1000; /* Keep it above other elements */
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto;
  background-color: rgba(0,0,0,0.5); /* dark overlay */
}

/* Modal content box */
.modal-content {
  background-color: #fff;
  margin: 5% auto;
  padding: 20px;
  border-radius: 10px;
  width: 80%;
  max-width: 900px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.3);
  animation: fadeIn 0.3s ease;
}

/* Close button style */
.close {
  color: #aaa;
  float: right;
  font-size: 24px;
  font-weight: bold;
  cursor: pointer;
}
.close:hover {
  color: #000;
}

/* Simple fade animation */
@keyframes fadeIn {
  from {opacity: 0;}
  to {opacity: 1;}
}
    * {
        box-sizing: border-box;
    }

    .two-partition {
        display: flex;
        flex-wrap: nowrap;
        width: 100%;
        min-height: 500px;
    }

    .left-panel {
        flex: 0 0 15%; /* fixed width 15% */
        background: #70a085ff;
        padding: 20px 10px;
        border-radius: 10px 0 0 0px;
    }

    .right-panel {
        flex: 1; /* take the rest of the space */
        background: rgba(168, 100, 100, 0.33);
        border-radius: 0 10px 0 0;
        padding: 20px;
        min-width: 0; /* prevent overflow */
    }

    /* Menu cards inside left panel */
    .left-panel .menu-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .menu-card {
        background: #fff;
        color: #2c3e50;
        border-radius: 12px;
        padding: 10px;
        text-align: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        cursor: pointer;
        transition: 0.3s;
    }

    .menu-card:hover {
        transform: translateY(-5px);
    }

    .menu-card img {
        width: 40px;
        margin-bottom: 8px;
    }

    .menu-card h3 {
        font-size: 14px;
        margin: 0;
    }

    /* Tablet view */
    @media (max-width: 1024px) {
        .left-panel {
            flex: 0 0 25%;
        }
    }

    /* Mobile view */
    @media (max-width: 768px) {
        .two-partition {
            flex-direction: column;
        }

        .left-panel, .right-panel {
            flex: none;
            width: 100%;
            border-radius: 10px;
        }

        .left-panel .menu-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 480px) {
        .left-panel .menu-grid {
            grid-template-columns: 1fr;
        }
    }


    /* Footer */
        .footer {
            height: 30px;
            background: #2c3e50;
            color: #ecf0f1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            border-radius: 0 0 15px 15px; /* bottom-left and bottom-right rounded */
        }
    /* Container with scroll */
.table-container {
    max-height: 600px; /* Adjust scrollable height */
    overflow-y: auto;
    border: 1px solid #ddd;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

/* Table formatting */
#stallTable {
    width: 100%;
    /* //height: 4000px; Adjust scrollable height */
    border-collapse: collapse;
    font-family: Arial, sans-serif;
    font-size: 14px;
    text-align: center;
}

/* Sticky header */
#stallTable thead {
    position: sticky;
    top: 0;
    background: #2ecc71;
    color: white;
    z-index: 2;
}

/* Cell styles */
#stallTable th, #stallTable td {
    padding: 10px;
    border: 1px solid #ddd;
}

/* Row hover + zebra */
#stallTable tbody tr:nth-child(even) {
    background-color: #f9f9f9;
}

#stallTable tbody tr:hover {
    background-color: #e8f5e9;
    transition: 0.2s;
}

/* Modern thin scrollbar */
.table-container::-webkit-scrollbar {
    width: 6px;
}

.table-container::-webkit-scrollbar-track {
    background: transparent;
}

.table-container::-webkit-scrollbar-thumb {
    background-color: #2ecc71;
    border-radius: 4px;
}

.table-container::-webkit-scrollbar-thumb:hover {
    background-color: #27ae60;
}

/* Firefox scrollbar */
.table-container {
    scrollbar-width: thin;
    scrollbar-color: #2ecc71 transparent;
}
</style>

<div class="content">
    <div class="white-box">
        <div class="two-partition">
            
            <!-- Left panel (menu) -->
            <div class="left-panel">
                <div class="menu-grid">
                    <div class="menu-card" onclick="window.location.href='Budgetarian_PriceList.php?<?php echo $Links?>'">
                        <img src="../Image/Icon_Product.gif" alt="">
                        <h3>Price List</h3>
                    </div>
                    <div class="menu-card" onclick="window.location.href='Budgetarian_Stalls.php?<?php echo $Links?>'">
                        <img src="../Image/Icon_Stalls.gif" alt="">
                        <h3>Stalls</h3>
                    </div>
                    <div class="menu-card" onclick="window.location.href='Budgetarian_BudgetCalcu.php?<?php echo $Links?>'">
                        <img src="../Image/Icon_Calcu.gif" alt="">
                        <h3>Budget Calculator</h3>
                    </div>
                    <div class="menu-card" onclick="window.location.href='Budgetarian_CustomerList.php?<?php echo $Links?>'">
                        <img src="../Image/Icon_Cart.gif" alt="">
                        <h3>My Cart</h3>
                    </div>
                    <div class="menu-card full">
                        <img src="https://cdn-icons-png.flaticon.com/512/2917/2917995.png" alt="">
                        <h3>Recipes</h3>
                    </div>
                    <div class="menu-card" onclick="window.location.href='../index.php'">
                        <img src="../Image/Icon_LogOut.gif" alt="">
                        <h3>Logout</h3>
                    </div>
                </div>
            </div>

            <!-- Right panel (main content) -->
            <div class="right-panel">
                <!-- Add your dashboard or dynamic content here -->

