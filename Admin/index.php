<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="icon" href="img/logo2.png" type="image/x-icon">
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <header>
        <a class="logo" href="index.php"><img src="img/logo.png" alt=""></a>
        <nav class="navbar">
            <button class="logoutbtn" onclick="confirmLogout()">Logout</button>
        </nav>

        <script>
            function confirmLogout() {
                // Display confirmation dialog
                if (confirm("Are you sure you want to log out?")) {
                    // If user confirms, redirect to admin.php
                    window.location.href = "admin.php";
                } else {
                    // If user cancels, do nothing
                    return false;
                }
            }
        </script>

    </header>

    <nav class="second-navbar">
        <a href="add.php">Add Product</a>
        <a href="orde.php">Order Details</a>
        <a href="viewprod.php">View/Edit Product</a>
        <a href="registered.php">Registered Customer</a>
    </nav>

<!--  -->
<div class="section2">
    <div class="dashboard-title">
        <h1>Admin Dashboard</h1>
    </div>
        
   
    <div class="boxes">

     <a href="add.php" class="square4">
            <img src="img/burger.png" alt="">
            <h3 style="margin-left: 75px;">Add Product</h3>
        </a>

        <a href="orde.php" class="square1">
            <img src="img/purchase-order.png" alt="">
            <h3 style="margin-left: 70px;">Order Details</h3>
        </a>

        <a href="viewprod.php" class="square2">
            <img src="img/show.png" alt="">
            <h3 style="margin-left: 45px;">View/Edit Products</h3>
        </a>

        <a href="registered.php" class="square3">
            <img src="img/user.png" alt="">
            <h3 style="margin-left: 40px;">Registered Customer</h3>
        </a>
        
      
    </div>

    </div>
</div>
</body>
</html>

