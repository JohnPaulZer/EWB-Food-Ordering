<?php session_start(); ?>
<?php include 'connect.php'; ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="img/logo2.png" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Teko:wght@300..700&display=swap" rel="stylesheet">
    <title>Explosive Burger</title>
</head>
<body>
<header>
    <div class="logo">
        <a href="index.php"><img src="img/logo.png" alt="Explosive Burger Logo"></a>
    </div>
    <nav class="navbar">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="menu.php">Menu</a></li>
            <li><a href="about.php" class="active">About Us</a></li>
        </ul>
    
        <?php

        $row_count = 0;

        if (isset($_SESSION['id'])) {
        $user_id = $_SESSION['id'];
        $select = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = $user_id") or die('query failed');
        $row_count = mysqli_num_rows($select);
        
    } 
         
        ?>

        <div class="icons">
            <a href="cart.php"><img src="img/cart.png" alt=""><span><sup><?php echo $row_count?></sup></span></a>

            <script>

            </script>
            
            
            
            <?php
            if (isset($_SESSION['user_name'])) {
                $firstLetter = substr($_SESSION['user_name'], 0, 1); 
                echo "<div class='user'>$firstLetter";
                echo "<div class='dropdown-content'>
                        <a href='viewpurhase.php'>View Purhase</a>
                        <a href='logout.php'>Log Out</a>
                    </div>";
                echo "</div>";
            } else {
                echo "<a href='user.php'>Login</a>"; 
            }
            ?>
        </div>
    </nav>
</header>



    <section style="min-height: 550px;">
        <div class="a">
            <p>EXPLOSIVE <span style="color:#FF6F00; margin-left: 1px;">BURGER</span></p>
            <h1>Welcome to Explosive Burger Sipocot! Our mission is to bring you the most mouth-watering <br>
            and explosive burger experience right in the heart of Sipocot. At Explosive Burger Sipocot, we <br>
            pride ourselves on delivering top-quality burgers that are packed with flavor and crafted with the <br>
            freshest ingredients. Our website is designed to make your ordering process seamless and enjoyable, <br>
            ensuring you can easily browse our menu, place your order, and track your delivery in real-time. We <br>
            proudly serve the following areas: SOOC, North and South Villazar, Bolo Norte, Bolo Sur, Alteza, Impig, <br>
            and North and South Centro Sipocot. Join us in experiencing the explosion of flavors that will leave your <br>
            taste buds craving for more!</h1>
            <img src="img/log.png" alt="">
        </div>

    </section>

    <footer>
        <div class="footer">
            <div class="footer-logo">
                <img src="img/logo.png" alt="">
            </div>

            <div class="footcon">
                <h1>CONTACT US</h1>
                <p>+63 928 874 8882</p>
                <p>ebsipocotbranch@gmail.com</p>
            </div>

            <div class="footpage">
                <h1>PAGES</h1>
                <p><a href="https://web.facebook.com/profile.php?id=100086600950922" target="_blank">Explosive Burger- Sipocot Branch</a></p>
            </div>

            <div class="footdev">
                <h1>WE DELIVER AT</h1>
                <p>SOOC <br>
                    NORTH AND SOUTH VILLAZAR  <br>
                    BOLO NORTE<br>
                    BOLO SUR <br>
                    ALTEZA<br>
                    IMPIG<br>
                    NORTH AND SOUTH CENTRO SIPOCOT</p>
            </div>
        </div>
    </footer>
</body>
</html>
