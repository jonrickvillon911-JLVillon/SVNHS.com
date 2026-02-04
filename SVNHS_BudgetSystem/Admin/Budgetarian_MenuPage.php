<?php
include("Main_page.php");
   // $budget = $_GET['Budget']; // not hashed password Budget=150000&Client=Jonrick&User=202cb962ac59075b964b07152d234b70
	$User = $_GET['User'];
	//$budget = $_GET['Budget'];
	//$Client = $_GET['Client'];
   	$Links = "User=".$User;
?>

<style>
    /*Moda;*/

/* Modal background overlay */

    /* Two-part layout */
        .two-partition {
            display: flex;
            width: 100%;
            height: 100%;
            min-height: 500px; /* adjust as needed */
        }

        /* Left side (20%) */
        .left-panel {
            width: 10%;
            background: #70a085ff;
            padding: 20px 10px;
            border-radius: 10px 0 0 10px;
        }

        /* Right side (80%) */
        .right-panel {
            width: 90%;
            background: rgba(168, 100, 100, 0.33); /* low opacity box */
            border-radius: 0 10px 10px 0;
            padding: 20px;
        }

        /* Menu Grid inside left panel */
        .left-panel .menu-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 15px;
        }
        .left-panel .menu-card {
            background: #fff;
            color: #2c3e50;
            border-radius: 12px;
            padding: 10px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            cursor: pointer;
            transition: 0.3s;
        }
        .left-panel .menu-card:hover {
            transform: translateY(-5px);
        }
        .left-panel .menu-card img {
            width: 40px;
            margin-bottom: 1px;
        }
        .left-panel .menu-card h3 {
            font-size: 14px;
            margin: 0;
        }
    /* Two-part layout Modal */
    .two-partitionmodal {
        display: flex;
        width: 100%;
        height: 100%;
        min-height: 500px; /* adjust as needed */
    }

    /* Left side (20%) */
    .left-panelmodal {
        width: 80%;
        background: rgba(168, 100, 100, 0.33); /* low opacity box */
        padding: 20px 10px;
        border-radius: 10px 0 0 10px;
    }

    /* Right side (80%) */
    .right-panelmodal {
        width: 20%;
        background: #70a085ff;
        border-radius: 0 10px 10px 0;
        padding: 20px;
    }


.table-container {    /* Container with scroll */
    max-height: 640px; /* Adjust scrollable height */
    overflow-y: auto;
    border: 1px solid gray;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}#stallTable {/* Table formatting */
    width: 100%;
    /*max-height: 700px;  Adjust scrollable height */
    border-collapse: collapse;
    font-family: Arial, sans-serif;
    font-size: 14px;
    text-align: center;
}#stallTable thead {/* Sticky header */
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
            
            <!-- Left 20% partition with menu grid -->
            <div class="left-panel">
                <div class="menu-grid">
                    <div class="menu-card" onclick="window.location.href='Budgetarian_PriceList.php?<?php echo $Links?>'">
                        <img src="../Image/Icon_Product.gif" alt="">
                        <h3>Product List</h3>
                    </div>
                    <div class="menu-card" onclick="window.location.href='Budgetarian_Stalls.php?<?php echo $Links?>'">
                        <img src="../Image/Icon_Stalls.gif" alt="">
                        <h3>Stalls</h3>
                    </div>
                    <div class="menu-card"  onclick="window.location.href='Budgetarian_CustomerList.php?<?php echo $Links?>'">
                    <img src="../Image/Icon_Cart.gif" alt="">
                        <h3>Cart</h3>
                    </div>
                    <div class="menu-card full">
                        <img src="https://cdn-icons-png.flaticon.com/512/2917/2917995.png" alt="">
                        <h3>Recipes</h3>
                    </div>
                    <div class="menu-card" onclick="window.location.href='Budgetarian_Home.php?<?php echo $Links?>'">
                        <img src="../Image/CashYa App Logo.png" alt="">
                        <h3>Budgetarian App Home</h3>
                    </div>                    
                </div>
            </div>

            <!-- Right 80% partition with blank low-opacity box -->
            <div class="right-panel">
                <!-- Empty space for now -->
