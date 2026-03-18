<?php
    session_start();
    include 'connect.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id'])) {
        $product_id = $_POST['product_id'];

        $sql = "SELECT p.product_id, p.product_name, p.description, p.product_img,
                    jp.jprice AS junior_price, jp.jstock AS junior_stock,
                    mp.mprice AS mega_price, mp.mstock AS mega_stock
                FROM product p
                LEFT JOIN junior_product jp ON p.product_id = jp.product_id
                LEFT JOIN mega_product mp ON p.product_id = mp.product_id
                WHERE p.product_id = '$product_id'";

        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $productName = $row["product_name"];
            $productDesc = $row["description"];
            $productImg = $row["product_img"];
            $jprice = $row["junior_price"];
            $jstock = $row["junior_stock"]; 
            $mprice = $row["mega_price"];
            $mstock = $row["mega_stock"];
           
        } else {
            echo "Product not found.";
            exit();
        }

        if (isset($_SESSION['id'])) {
            $user_id = $_SESSION['id'];
            $user_sql = "SELECT baranggay,municipality,landmark FROM user_details WHERE user_id = '$user_id'";
            $user_result = $conn->query($user_sql);
            if ($user_result->num_rows > 0) {
                $user_row = $user_result->fetch_assoc();
                $baranggay = $user_row["baranggay"];
                $municipality = $user_row["municipality"];
                $landmark = $user_row["landmark"];
            } else {
                $userAddress = "Address not found.";
            }
        } else {
            $userAddress = "User not logged in.";
        }

    
    } 
    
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
        <title><?php echo $productName; ?> - Explosive Burger</title>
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
    <div class="product">
            <a href="menu.php">< Back to Menu</a>
            <h5>Delivery Address: <span style="font-weight:normal;"><?php echo $baranggay?>   <?php echo $municipality?> <?php echo $landmark?></span></h5>
            <h1><?php echo $productName; ?></h1>
            <img src="Admin/img/<?php echo $productImg; ?>" alt="<?php echo htmlspecialchars($productName); ?>">
            <h2><?php echo $productDesc; ?></h2>
            <div class="size">
                <label class="size-label">
                    <input type="radio" name="size" value="Junior" id="size-junior" onclick="updateStock()" checked>
                    <span class="radio-button">Junior</span>
                </label>
                <label class="size-label">
                    <input type="radio" name="size" value="Mega" id="size-mega" onclick="updateStock()">
                    <span class="radio-button">Mega</span>
                </label>
            </div>

            <p id="stockDisplay">Stock:</p>


            <div class="quantity-selector">
                <button type="button" onclick="decreaseQuantity()">-</button>
                <input type="number" id="quantity" name="quantity" value="1" min="1" readonly>
                <button type="button" onclick="increaseQuantity()">+</button>
            </div>

            <script>
                
                function increaseQuantity() {
                var quantityInput = document.getElementById('quantity');
                var currentValue = parseInt(quantityInput.value);
                var selectedSize = document.querySelector('input[name="size"]:checked').value;
                var maxStock = selectedSize === 'Junior' ? <?php echo $jstock; ?> : <?php echo $mstock; ?>;
                
            if (currentValue < maxStock) {
                    quantityInput.value = currentValue + 1;
                    updateAmountDue();
                    }
            }

            function decreaseQuantity() {
                var quantityInput = document.getElementById('quantity');
                var currentValue = parseInt(quantityInput.value);
                if (currentValue > 1) {
                    quantityInput.value = currentValue - 1;
                    updateAmountDue();
                }
            }

            </script>

            <div class="amtdue">
                <h6 id="amountDueDisplay">Amount Due:</h6>
                <p>Note: +30 for shipping fee</p>
            </div>

            <script>
            function updateAmountDue() {
                const selectedSize = document.querySelector('input[name="size"]:checked').value;
                const quantity = parseInt(document.getElementById('quantity').value);
                let price;
                
                if (selectedSize === 'Junior') {
                    price = <?php echo $jprice; ?>;
                } else if (selectedSize === 'Mega') {
                    price = <?php echo $mprice; ?>;
                }
                
                const subtotal = price * quantity;
                const shippingFee = 30; 
                
                const totalAmountDue = subtotal + shippingFee;
                document.getElementById('amountDueDisplay').innerText = `Amount Due: PHP ${totalAmountDue}`;
                
               
                document.getElementById('hiddenSubtotal2').value = subtotal;
                
                return true;
            }
            
            
            document.querySelectorAll('input[name="size"], #quantity').forEach(item => {
                item.addEventListener('change', updateAmountDue);
            });

            window.onload = function() {
                updateAmountDue();
            };
        </script>


<div class="payment">
            <h1>Payment Option:</h1>
            <input type="radio" id="pay" name="pay" value="cod" required checked>
            <label for="pay">Cash On Delivery</label><br>    
        </div>

            <div class="form">
                <form action="orderprocess.php" method="post">
                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                    <input type="hidden" name="product_name" value="<?php echo $productName; ?>">
                    <input type="hidden" name="product_desc" value="<?php echo $productDesc; ?>">
                    <input type="hidden" name="product_img" value="<?php echo $productImg; ?>">
                    <input type="hidden" name="quantity" id="hiddenQuantity2" value="1">
                    <input type="hidden" name="product_var" id="hiddenSize2" value="">
                    <input type="hidden" name="product_price" id="hiddenPrice2" value="">
                    <input type="hidden" name="subtotal" id="hiddenSubtotal2" value="">
                    <input type="hidden" name="junior_stock" value="<?php echo $jstock; ?>">
                     <input type="hidden" name="mega_stock" value="<?php echo $mstock; ?>">
                    <button class="jp" type="submit" name="ordernow" onclick="setHiddenValues()">Buy Now</button>
                </form>
            </div>
        </div>
    </section>

    <script>
             function updateStock() {
            const selectedSize = document.querySelector('input[name="size"]:checked').value;
            const stockDisplay = document.getElementById('stockDisplay');
            let stock;

            if (selectedSize === 'Junior') {
                stock = <?php echo $jstock; ?>;
            } else if (selectedSize === 'Mega') {
                stock = <?php echo $mstock; ?>;
            }

            stockDisplay.innerText = `Stock: ${stock}`;
            document.getElementById('quantity').max = stock;
            document.getElementById('quantity').value = 1;
            
        }
          
            function setHiddenValues() {
            
            const selectedSize = document.querySelector('input[name="size"]:checked').value;

            let price;
            if (selectedSize === 'Junior') {
                price = <?php echo $jprice; ?>;
            } else if (selectedSize === 'Mega') {
                price = <?php echo $mprice; ?>;
            }

            const quantity = document.getElementById('quantity').value;
            const subtotal = price * quantity;

            document.getElementById('hiddenSize2').value = selectedSize;
            document.getElementById('hiddenPrice2').value = price;
            document.getElementById('hiddenQuantity2').value = quantity;
            document.getElementById('hiddenSubtotal2').value = subtotal;

        
            return true;
            
            }

        window.onload = function() {
        updateStock();
        updateAmountDue(); 
        document.getElementById('quantity').value = 1;  
         };

        </script>

    



    <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id'])) {
        $productId = $_POST['product_id'];
        
        if (isset($_POST['product_name']) && isset($_POST['product_desc']) && isset($_POST['product_price']) && isset($_POST['product_img']) && isset($_POST['quantity'])) {
            $productName = $_POST['product_name'];
            $productDesc = $_POST['product_desc'];
            $productImg = $_POST['product_img'];
            $quantity = $_POST['quantity'];
        } else {
            exit();
        }

    }
    ?>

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