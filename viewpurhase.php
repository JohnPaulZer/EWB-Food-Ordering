<?php 
session_start();
include 'connect.php'; 

if (!isset($_SESSION['id'])) {
    header("Location: user.php");
    exit();
}

$id = $_SESSION['id'];

?>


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
            <li><a href="index.php" >Home</a></li>
            <li><a href="menu.php">Menu</a></li>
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

<section style="min-height: 700px;">
<div class="purch">
    <h1>View Purchase</h1>
    <h2><a href="viewpurhase.php" class="active">Purchase</a></h2>
    <h3><a href="fordev.php">For Delivery</a></h3>
    <h4><a href="complete.php">Completed</a></h4>
</div>


    <div class="dets">
        <?php 

        $sql = "SELECT od.*, p.product_name, p.description, p.product_img 
        FROM order_details od 
        JOIN product p ON od.product_name = p.product_name 
        WHERE od.user_id = $id AND od.order_status NOT IN ('On Delivery', 'Completed')";
        $result = $conn->query($sql);   
        $total_purchase = 0;

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $pname = $row['product_name'];
                $product_img = $row['product_img'];
                $quan = $row['quantity'];
                $sub = $row['sub_total'];
                $var = $row['product_var'];
                $pimg = $row['product_img'];
                $desc = $row['description'];
                $status =$row['order_status'];

                $total_purchase += $sub;
        ?>
        <div class="det">
            <h2><?php echo $pname ?></h2>
            <h3><?php echo $desc ?></h3>
            <h4>Variation: <?php echo $var ?></h4>
            <h5>x <?php echo $quan ?></h5>
            <h6>Total: <?php echo $sub ?></h6>
            <img src="Admin/img/<?php echo $pimg ?>" alt="">
        </div>
        <?php
            }
        }else {
            echo "<div class='emptymess'>
                    <p>No items in your purchase history.</p>
                    <img src='img/empty1.png' alt='Empty Cart Image'>
                  </div>";
        }
        
        ?>
</div>


<?php if ($result && $result->num_rows > 0) { ?>
    <div class="stats">
        
    <?php 
        $shipping_fee = 30; 
        $overall = $total_purchase + $shipping_fee;
    ?>
        <h2>Total Purchase: <?php echo number_format($overall, 2); ?></h2> 
        <input type="hidden"  value ="<?php echo $status?>">
        <h1>Status: <span style="margin-left: 5px; color: #FF6F00; font-weight: 450;">Pending</span></h1>
    </div>
    <?php } ?>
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
