<?php
include("db.php");

$Users = $_GET['User'];
//$budget = $_POST['budget'];
//$Client = $_POST['Client'];
//    if($budget==""){
//        $budget = $_GET['Budget'];
//        $Client = $_GET['Client'];
//    }else{
//        $budget = $budget;
//         $Client = $Client;
//    }

$Links = "User=" . $Users;

// --- Validate user existence ---
$query = "SELECT * FROM users WHERE password='$Users'";
$result = mysqli_query($conn, $query) or die("Error in query: $query. " . mysqli_error($conn));

if (mysqli_num_rows($result) == 0) {
    echo "<script>
        alert('⚠️ User is missing or not found.');
        window.location.href = '../index.php';
    </script>";
    exit();
}

while ($rowuser = mysqli_fetch_array($result)) {
    $username = $rowuser['username'];
    $Position = $rowuser['Position'];
}

//$links = $username;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SVNHS System Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f6f9;
            height: 100vh;
            display: flex;
        }

        /* Sidebar */
            .sidebar {
                position: fixed;
                top: 0; left: 0;
                width: 220px;
                height: 100%;
                background: #2a5298;
                color: white;
                padding-top: 20px;
            }
            .sidebar h2 {
                text-align: center;
                margin-bottom: 30px;
                font-family: "Showcard Gothic", cursive;
            }
            .sidebar a {
                display: block;
                padding: 12px 20px;
                color: white;
                text-decoration: none;
                font-size: 15px;
            }
            .sidebar a:hover {
                background: #1e3c72;
            }

        /* Main Area (Topbar + Content + Footer) */
            .main {
                margin-left: 220px;   /* offset for sidebar */
                display: flex;
                flex-direction: column;
                height: 100vh;
                width: calc(100% - 220px);
            }

        /* Topbar */
            .topbar {
                background: white;
                padding: 15px 25px;
                box-shadow: 0 2px 5px rgba(0,0,0,0.1);
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .topbar .user {
                font-weight: bold;
            }

        /* Content */
            .content {
                flex: 1; /* fills space between topbar and footer */
                padding: 10px;
                height: 100%;
                position: relative;
                overflow-y: auto;
            }
            .white-box {
                background: rgba(255, 255, 255, 0.5);
                border-radius: 5px;
                padding: 20px;
                height: 93%;
                
                
                box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            }
            .content::before {
                content: "";
                position: absolute;
                top: 0; left: 0; right: 0; bottom: 0;
                background: url('Images/SVNHS_SchoolGate.jpg') no-repeat center center;
                background-size: cover;
                opacity: 0.15;
                z-index: -1;
            }

            .card-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
                gap: 20px;
            }
            .card {
                background: white;
                padding: 25px;
                border-radius: 10px;
                text-align: center;
                box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                transition: 0.3s;
                cursor: pointer;
            }
            .card:hover {
                transform: translateY(-5px);
            }
            .card img {
                width: 50px;
                margin-bottom: 15px;
            }
            .card h3 {
                margin: 0;
                font-size: 18px;
                color: #333;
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
            }

        /* Logout */
            .logout {
                color: white;
                background: #e74c3c;
                padding: 10px 15px;
                border-radius: 5px;
                text-decoration: none;
                font-size: 14px;
            }
            .logout:hover {
                background: #c0392b;
            }
        /* Modal background */ 
        .modal { 
            display: none; 
            position: fixed; 
            z-index: 1000; 
            left: 0; 
            top: 0; 
            width: 100%; 
            height: 100%; 
            background-color: rgba(0,0,0,0.5); 
        }.modal-content {/* Modal box */ 
            background: white; 
            margin: 5% auto; 
            padding: 20px; 
            border-radius: 10px; 
            width: 50%; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.3); 
            animation: fadeIn 0.3s; 
            text-align: center; 
        }@keyframes fadeIn { from {opacity: 0; transform: translateY(-20px);} to {opacity: 1; transform: translateY(0);} }
        /* Close button */ .close { color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; } .close:hover { color: red; }
    </style>
</head>
<body>

    <!-- Sidebar -->
        <div class="sidebar">
            <h2>San Vicente-NHS</h2>
            <a href="Welcome.php?<?php echo $Links?>">📊 Dashboard</a>
            <a href="Mission.php?<?php echo $Links?>">🏫 Mission</a>
            <a href="Vission.php?<?php echo $Links?>">🎯 Vision</a>
            <a href="Faculty.php?<?php echo $Links?>">👨‍🏫 Faculty</a>
            <a href="About.php?<?php echo $Links?>">ℹ️ About</a>
            <a href="#">📦 Budgetarian</a>
            <a href="Events.php?<?php echo $Links?>">📅 Events</a>
            <a href="#">⚙️ Settings</a>
            <a href="../index.php" class="logout">🚪 Logout</a>
        </div>
    <!-- Main -->
    <div class="main">
        <!-- Topbar -->
        <div class="topbar">
            <div><?php echo $Dashboard?></div>
            <div class="user">Welcome, <?php echo $username; ?> 👤</div>
        </div>

        <!-- Content -->
