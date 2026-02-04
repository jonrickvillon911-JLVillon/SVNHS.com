<?php
session_start();
ob_start();
include("db.php");

$message = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $hasedpassword = md5($_POST['password']); // hashed password
    $password = $_POST['password']; // not hashed password

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$hasedpassword'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['username'] = $username;
        header("Location: Admin/Welcome.php?User=$hasedpassword");
        exit();
    } else {
        $message = "Invalid Username or Password!";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SVNHS Login Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- responsive -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* ======= General Body and Animated Background ======= */
        body {
            margin: 0;
            font-family: "Century Gothic", sans-serif;
            background: url('Image/anime-school-background-dh3ommnxthw4nln7.jpg') no-repeat center center/cover;
            transition: background 1s ease-in-out;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(4px);
        }

        /* ======= Card Container ======= */
        .card-container {
            position: relative;
            width: 400px;
            max-width: 90%;
            height: 480px;
            overflow: hidden;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
            animation: fadeIn 1s ease-in-out;
            z-index: 2;
        }

        /* ======= Slides ======= */
        .slides {
            display: flex;
            width: 200%;
            transition: transform 0.6s ease;
        }

        .slide {
            width: 50%;
            padding: 40px 30px;
            box-sizing: border-box;
            text-align: center;
        }

        .slide img {
            width: 90px;
            margin-bottom: 15px;
        }

        .slide h2 {
            font-family: "Showcard Gothic", cursive;
            color: #2a5298;
            margin-bottom: 20px;
            font-size: 24px;
        }

        /* ======= Form and Buttons ======= */
        input[type=text],
        input[type=password] {
            width: 80%;
            padding: 12px;
            margin: 8px 0;
            border: 2px solid #2a5298;
            border-radius: 8px;
            font-size: 16px;
        }

        input[type=submit],
        .open-budget-btn {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            border: none;
            border-radius: 8px;
            background: #2a5298;
            color: white;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type=submit]:hover,
        .open-budget-btn:hover {
            background: #1e3c72;
        }

        .error {
            margin-top: 10px;
            color: red;
            font-weight: bold;
        }

        /* ======= Arrows Navigation ======= */
        .nav-arrows {
            position: absolute;
            top: 20%;
            left: 0;
            right: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transform: translateY(-50%);
            padding: 0 20px;
            pointer-events: none;
        }

        .nav-arrows i {
            color: #2a5298;
            font-size: 34px;
            cursor: pointer;
            transition: 0.3s;
            pointer-events: auto;
        }

        .nav-arrows i:hover {
            color: #1e3c72;
        }

        /* ======= Footer ======= */
        .footer-text {
            position: absolute;
            bottom: 10px;
            width: 100%;
            text-align: center;
            color: #444;
            font-size: 13px;
        }

        /* ======= Animation ======= */
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        /* ======= Responsive Design ======= */
        @media (max-width: 768px) {
            .card-container {
                width: 95%;
                height: auto;
                padding-bottom: 20px;
            }

            .slide {
                padding: 25px;
            }

            .slide h2 {
                font-size: 20px;
            }

            .slide img {
                width: 70px;
            }

            input[type=text],
            input[type=password] {
                font-size: 14px;
            }

            input[type=submit],
            .open-budget-btn {
                font-size: 16px;
            }

            .nav-arrows i {
                font-size: 28px;
            }

            .footer-text {
                font-size: 12px;
            }
        }
        /* ======= Budget Modal Styling ======= */
  .modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0; top: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.5);
  }
  .modal-content {
    background: #fff;
    margin: 10% auto;
    padding: 20px;
    border-radius: 15px;
    width: 90%;
    max-width: 400px;
    text-align: center;
    animation: fadeIn 0.4s ease;
  }
  .budget-close {
    float: right;
    font-size: 24px;
    cursor: pointer;
    color: #333;
  }
  .budget-close:hover {
    color: #e74c3c;
  }
  @keyframes fadeIn {
    from {opacity: 0; transform: translateY(-20px);}
    to {opacity: 1; transform: translateY(0);}
  }
    </style>
</head>
<body id="bodyBg">

    <div class="card-container">
        <div class="slides" id="slides">
            <!-- ======= Slide 1: School Login ======= -->
            <div class="slide">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="">
                <h2>Admin System Login</h2>
                <form method="POST" action="">
                    <input type="text" name="username" placeholder="Enter Username" required>
                    <input type="password" name="password" placeholder="Enter Password" required>
                    <input type="submit" name="login" value="Login">
                </form>
                <p class="error"><?php echo $message; ?></p>
            </div>

            <!-- ======= Slide 2: Budget App ======= -->
            <div class="slide">
                <img src="Image/CashYa App Logo.png" alt="">
                <h2>CashYa App</h2>
                <p style="font-size:15px; color:#333; margin-bottom:25px;">
                    Manage and track your budgetary funds effectively.
                </p>
                    <button type="button" class="open-budget-btn" id="openBudgetBtn">
                        Open Budget App
                    </button>
            </div>
        </div>

        <!-- ======= Arrows ======= -->
        <div class="nav-arrows">
            <i class="fa-solid fa-circle-chevron-left" onclick="prevSlide()"></i>
            <i class="fa-solid fa-circle-chevron-right" onclick="nextSlide()"></i>
        </div>

        <!-- ======= Footer ======= -->
        <div class="footer-text">
            SVNHS <?php echo date("Y"); ?> School Admin System
        </div>
    </div>
<!-- Budget Modal -->
<div id="budgetModal" class="modal">
  <div class="modal-content">
    <span class="budget-close">&times;</span>
    <h2>Enter Budget Details</h2>
    <p>Please fill in your name and budget amount before continuing.</p>
    <form id="budgetForm" method="POST" action="Budgetarian/Budgetarian_Home.php">
      <input type="text" name="name" id="budgetName" placeholder="Enter your name" required
             style="width: 90%; padding: 10px; margin: 8px 0; border: 1px solid #aaa; border-radius: 6px;">
      <input type="number" name="budget" id="budgetAmount" placeholder="Enter budget amount" required
             style="width: 90%; padding: 10px; margin: 8px 0; border: 1px solid #aaa; border-radius: 6px;">
      <button type="submit"
              style="padding: 10px 20px; background: #2a5298; color: white; border: none; border-radius: 6px; cursor: pointer;">
        Continue
      </button>
    </form>
  </div>
</div>
    <script>
        let currentSlide = 0;
        const slides = document.getElementById("slides");
        const body = document.getElementById("bodyBg");

        const backgrounds = [
            "url('https://wallpapers.com/images/featured-full/anime-school-background-dh3ommnxthw4nln7.jpg)", // school
            "url('https://media.philstar.com/photos/2022/06/10/skyfiber-1_2022-06-10_11-18-34_gallery.jpg')"  // finance
        ];

        function updateBackground() {
            body.style.backgroundImage = backgrounds[currentSlide];
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % 2;
            slides.style.transform = `translateX(-${currentSlide * 50}%)`;
            updateBackground();
        }

        function prevSlide() {
            currentSlide = (currentSlide - 1 + 2) % 2;
            slides.style.transform = `translateX(-${currentSlide * 50}%)`;
            updateBackground();
        }

        // Initialize
        updateBackground();
    </script>
<script>
  const modal = document.getElementById("budgetModal");
  const openBtn = document.getElementById("openBudgetBtn");
  const closeBtn = document.querySelector(".budget-close");

  openBtn.addEventListener("click", function() {
    modal.style.display = "block";
  });

  closeBtn.addEventListener("click", function() {
    modal.style.display = "none";
  });

  window.addEventListener("click", function(e) {
    if (e.target == modal) {
      modal.style.display = "none";
    }
  });
</script>



</body>
</html>
