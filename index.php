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
            <li class="hideMode"><a href="index.php" class="active">Home</a></li>
            <li class="hideMode"><a href="menu.php">Menu</a></li>
            <li class="hideMode"><a href="about.php">About Us</a></li>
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
            <a class="hideMode" href="cart.php"><img src="img/cart.png" alt=""><span><sup><?php echo $row_count?></sup></span></a>

            <script>

            </script>
            
            
            
            <?php
            if (isset($_SESSION['user_name'])) {
                $firstLetter = substr($_SESSION['user_name'], 0, 1);
                echo "<div class='hideMode'>";
                echo "<div class='user' class='hideMode'>$firstLetter";
                echo "<div class='dropdown-content'>
                        <a href='viewpurhase.php'>View Purhase</a>
                        <a href='logout.php'>Log Out</a>
                    </div>";
                echo "</div>";
                echo "</div>";
            } else {
                echo "<a href='user.php'>Login</a>"; 
            }
            ?>
           
    </nav>

</header>

    <section>
        <div class="bod">
            <h1>EXPLOSIVE <span>BURGER</span></h1>
            <img src="img/log.png" alt="">
            <h2> Whether you're a traditionalist or an adventurous foodie, <br>
            our menu offers something to delight every palate. Experience <br>
            the thrill of explosive flavors at Explosive Burger today.</h2>
            <p> Each bite delivers a burst of savory satisfaction, <br>
            complemented by our secret sauces and innovative toppings.</p>
        </div>
        <form action="menu.php">
        <div class="but">
            <button>BUY NOW</button>
        </div>
        </form>

        <div class="abt">
            <div class="abts">
                <img src="img/bl.jpg" alt="">
                <h1>ABOUT US</h1>
                <h2>Welcome to Explosive Burger's Sipocot Branch – <br>
                where every bite is a burst of flavor! </h2>
                <p>At Explosive Burger Sipocot, we deliver extraordinary dining with every visit. <br>
                Our passion for crafting mouthwatering burgers shines through our use of fresh ingredients <br>
                and innovative recipes. Whether you're a burger enthusiast or seeking a great meal, Explosive <br>
                Burger Sipocot promises flavor-packed dishes and exceptional service. Come taste the explosion <br>
                of flavors everyone is talking about!</p>
            </div>
        </div>


        <div class="wall">
            <div class="walls">
                <img src="img/wall.jpg" alt="">
                <h1>INDULGE IN THE EXPLOSIVE FLAVORS <br>
                OF OUR SIGNATURE BURGER!</h1>
            </div>
        </div>


        <div class="men">
            <div class="menu">
                <h1>OFFERS</h1>
                <p>Experience the explosive flavor sensation of our signature burger</p>
            </div>
            <div class="menu-boxes">
                <?php
                include 'connect.php';

                $productIds = array(1, 2, 3, 5);

                foreach ($productIds as $productId) {
                    $sql = "SELECT * FROM product WHERE product_id = $productId";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $product_img = $row['product_img'];
                            echo "<div class='box'>";
                            echo "<img src='Admin/img/$product_img' alt='Product Image'>";
                            echo "<form action='product.php' method='post'>";
                            echo "<input type='hidden' name='product_id' value='$productId'>";
                            echo "<button type='submit'>VIEW PRODUCT</button>";
                            echo "</form>";
                            echo "</div>";
                            
                        }
                    } else {
                        echo "No product found with ID: $productId";
                    }
                }

                $conn->close();
                ?>
            </div>
        </div>

        

        <div class="loc">
            <div class="location">
                <h1>LOCATION</h1>
                <h3>Visit us Calagbangan, Sipocot for an explosive culinary <br>
                experience! Whether you're craving the comfort of dining in, <br>
                the convenience of takeout, or doorstep delivery, we've got you <br>
                covered. Enjoy our mouthwatering burgers wherever you are!</h3>
                <h2><iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3873.908677473561!2d122.95286937456024!3d13.844519995141209!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33a2050e8a89f3e7%3A0xc04e1cfd986c7ed5!2sExplosive%20Burger%20-%20Sipocot%20Branch!5e0!3m2!1sen!2sph!4v1716038394061!5m2!1sen!2sph" 
                    width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></h2>
            </div>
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
