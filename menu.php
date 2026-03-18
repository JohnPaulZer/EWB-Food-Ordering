<?php 
session_start();
include 'connect.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="menu.css">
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
            <li><a href="menu.php" class="active">Menu</a></li>
            <li><a href="about.php">About Us</a></li>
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
    <section>
        <div class="men1">
            <div class="menu1">
                <h1>Menu</h1>
                <h4>INDULGE IN THE EXPLOSIVE FLAVORS
                OF OUR BURGER!</h4>
                <div class="boxlo">
                    <h2>Burgers</h2>
                </div>
          
                <div class="prods">
                <?php

                include 'connect.php';

                    $sql = "SELECT * FROM product";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<div class='product-box'>
                                    
                                    <img src='Admin/img/" . $row["product_img"] . "' alt='" . $row["product_name"] . "'>
                                    <h3>" . $row["product_name"] ."</h3>
                                    <p>" . $row["description"] ."</p>
                                    
                                    <form action='product.php' method='post'>
                                    <input type='hidden' name='product_id' value='" . $row["product_id"] . "'>
                                    <input type='hidden' name='product_name' value='" . $row["product_name"] . "'>
                                    <input type='hidden' name='product_desc' value='" . $row["description"] . "'>
                                    <input type='hidden' name='product_img' value='" . $row["product_img"] . "'>
                                    <button class='addtocart' type='submit' name='viewproduct'>View Product</button>
                                </form>
                                    </div>";
                        }
                    } else {
                        echo "0 results";
                    }
                    $conn->close();
                    ?>
                </div>


            </div>
         
        </div>
      

    </section>

    <script>
        document.addEventListener('DOMContentLoaded', (event) => {
        const navLinks = document.querySelectorAll('.navbar ul li a');

        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                navLinks.forEach(nav => nav.classList.remove('active'));
                this.classList.add('active');
            });
        });
    });

    </script>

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

