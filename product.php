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

    } else {
        echo "Invalid request.";
        exit();
    }


    

    ?>

    

    

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['ordernow'])) {
        header("Location: ordernow.php");
        exit();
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
    <style>
        .modal {
        display: none; 
        position: fixed; 
        z-index: 1; 
        left: 0;
        top: 0;
        width: 100%; 
        height: 100%; 
        overflow: auto; 
        background-color: rgba(0,0,0,0.4); 
    }
    
    
    .modal-content {
        background-color: #fefefe;
        margin: 15% auto; 
        padding: 20px;
        border: 1px solid #888;
        width: 80%; 
    }
    

    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }
    
    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }

    </style>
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

    <section style="min-height: 750px;">
        <div class="product">
            <a href="menu.php">< Back to Menu</a>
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
            window.onload = function() {
            updateStock();
            document.getElementById('quantity').value = 1; // Set default quantity to 1
        };
        
            </script>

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
                    }
            }

            function decreaseQuantity() {
                var quantityInput = document.getElementById('quantity');
                var currentValue = parseInt(quantityInput.value);
                if (currentValue > 1) {
                    quantityInput.value = currentValue - 1;
                }
            }

            </script>

            <div class="form">
                <form action="product.php" method="post">
                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                    <input type="hidden" name="product_name" value="<?php echo $productName; ?>">
                    <input type="hidden" name="product_desc" value="<?php echo $productDesc; ?>">
                    <input type="hidden" name="product_img" value="<?php echo $productImg; ?>">
                    <input type="hidden" name="quantity" id="hiddenQuantity" value="1">
                    <input type="hidden" name="product_var" id="hiddenSize" value="">
                    <input type="hidden" name="product_price" id="hiddenPrice" value="">
                    <input type="hidden" name="subtotal" id="hiddenSubtotal" value="">
                    <button type="submit" name="addtocart" onclick="setHiddenValues()">Add to Cart</button>
                </form>
            <div class="form2">
                    <form action="ordernow.php" method="post" id="orderForm">
                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                    <input type="hidden" name="product_name" value="<?php echo $productName; ?>">
                    <input type="hidden" name="product_desc" value="<?php echo $productDesc; ?>">
                    <input type="hidden" name="product_img" value="<?php echo $productImg; ?>">
                    <input type="hidden" name="quantity" id="hiddenQuantity2" value="1">
                    <input type="hidden" name="product_var" id="hiddenSize2" value="">
                    <input type="hidden" name="product_price" id="hiddenPrice2" value="">
                    <input type="hidden" name="subtotal" id="hiddenSubtotal2" value="">
                    <button type="submit" name="ordernow" >Order Now</button>
                    </form>
            </div>
            </div>
        </div>
        <script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelector('#orderForm').addEventListener('submit', function(event) {
        if (!<?php echo isset($_SESSION['id']) ? 'true' : 'false'; ?>) {
            alert("You need to log in to place an order.");
            event.preventDefault(); // Prevent form submission
        }
    });
});
</script>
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
    <script>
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

    document.getElementById('hiddenSize').value = selectedSize;
    document.getElementById('hiddenPrice').value = price;
    document.getElementById('hiddenQuantity').value = quantity;
    document.getElementById('hiddenSubtotal').value = subtotal;

   
    return true;
    }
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

   

    <div id="myModal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <p>You need to login first.</p>
            </div>
        </div>

    <script>
        
    var modal = document.getElementById("myModal");

    var span = document.getElementsByClassName("close")[0];


    span.onclick = function() {
    modal.style.display = "none";
    }


    window.onload = function() {
    var isLoggedIn = <?php echo isset($_SESSION['id']) ? 'true' : 'false'; ?>;
    if (!isLoggedIn) {
        modal.style.display = "block";
    }
    }
    </script>

    </body>

    </html>
    <?php
// Check if the form for adding to cart is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['addtocart'])) {
  
    if (isset($_SESSION['id'])) {
        $id = $_SESSION['id'];
        $productvar = $_POST['product_var'];
        $subtotal = $_POST['subtotal']; 
        
    
        $quantity = $_POST['quantity'];

        
        $stock = 0; 
        if ($productvar === 'Junior') {
            $stock = $jstock; 
        } else if ($productvar === 'Mega') {
            $stock = $mstock; 
        }

        
        if ($quantity > $stock) {
           
            echo "<script>alert('Insufficient stock.');
                window.location.href = 'menu.php'; // Redirect to the menu page
                </script>";
            exit(); 
        }

      
        $select = mysqli_query($conn, "SELECT `user_id`, `product_name`, `product_var` FROM `cart` WHERE `user_id` = '$id' AND `product_name` = '$productName' AND `product_var` = '$productvar'");

        if (mysqli_num_rows($select) > 0) {
            // If the item is already in the cart, display a message and redirect back to the menu page
            echo "<script>alert('Item is already in the cart!');
            window.location.href='menu.php';</script>";
        } else {
            // Insert the item into the cart table
            $productPrice = $_POST['product_price'];
            $sql = "INSERT INTO `cart` (`user_id`, `product_name`, `product_desc`, `product_var`, `product_price`, `product_img`, `quantity`, `subtotal`) 
            VALUES ('$id','$productName','$productDesc','$productvar','$productPrice','$productImg', '$quantity','$subtotal')";
            
            if ($conn->query($sql) === TRUE) {
              
                echo "<script>alert('Item added to cart!')
                window.location.href='menu.php';</script>";
            } else {
                // If there's an error with the SQL query, display the error message
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }
        // Close the database connection
        $conn->close();
    }
}
?>

