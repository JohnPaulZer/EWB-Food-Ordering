<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['id'])) {
    exit();
}

if (isset($_POST['update_cart_items'])) {
    foreach ($_POST['quantity'] as $cartId => $quantity) {
        $quantity = (int)$quantity; // Ensure quantity is an integer

        // Fetch the unit price for the product
        $query = "SELECT product_price FROM cart WHERE cart_id = $cartId";
        $result = $conn->query($query);
        if ($result && $row = $result->fetch_assoc()) {
            $unitPrice = (float)$row['product_price'];
            $subtotal = $unitPrice * $quantity;

            // Update the quantity and subtotal in the cart table
            $sql = "UPDATE cart SET quantity = $quantity, subtotal = $subtotal WHERE cart_id = $cartId";

            if ($conn->query($sql) !== TRUE) {
                echo "Error updating quantity for cart ID $cartId: " . $conn->error . "<br>";
            }
        } else {
            echo "Error fetching product price for cart ID $cartId: " . $conn->error . "<br>";
        }
    }
}
?>

<?php 
include 'connect.php'; 

if (!isset($_SESSION['id'])) {
    header("Location: user.php");
    exit();
}

$id = $_SESSION['id'];
$user_details_sql = "SELECT first_name, last_name, phone_num, baranggay, municipality, landmark FROM user_details WHERE user_id = $id";
$user_details_result = $conn->query($user_details_sql);

if ($user_details_result->num_rows > 0) {
    $user_details = $user_details_result->fetch_assoc();
    $landmark = $user_details['landmark'];
    $phone = $user_details['phone_num'];
    $muni = $user_details['municipality'];
    $barrangay = $user_details['baranggay'];
    $fn = $user_details['first_name'];
    $ln = $user_details['last_name'];
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cart.css">
    <link rel="icon" href="img/logo2.png" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Teko:wght@300..700&display=swap" rel="stylesheet">
    <title>Explosive Burger</title>

    <style>
        #closeReceiptModal {
            position: absolute;
            top: 10px;
            right: 25px;
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            margin-left: 100px;
          
        }

        #closeReceiptModal:hover,
        #closeReceiptModal:focus {
            color: black;
            text-decoration: none;
            cursor: pointer
        }

        .modal img {
            height: 80px;
            width: 80px;
            margin-top: -10px;
            margin-left: 10px;
            
        }
    </style>

</head>
<body>
<header>
    <div class="logo">
        <img src="img/logo.png" alt="Explosive Burger Logo">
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
            <a href="cart.php"><img src="img/cart.png" alt="Cart"><span><sup><?php echo $row_count?></sup></span></a>
            <?php
            if (isset($_SESSION['user_name'])) {
                $firstLetter = substr($_SESSION['user_name'], 0, 1); 
                echo "<div class='user'>$firstLetter";
                echo "<div class='dropdown-content'>
                        <a href='#'>View Profile</a>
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
<div class="check-contain">
    <div class="check-contain">
        <div class="checcckk">
            <div class="chehead">
                <img src="img/location.png" alt="">
                <p>Delivery Address:</p>
                <h1><?php echo $fn?> <?php echo $ln?></h1> <br>
                <h2>(63+)<?php echo $phone?></h2><br>
                <address><?php echo $barrangay?>, <?php echo $muni?>, Camarines Sur, <?php echo $landmark?></address>
            </div>
        </div>
    </div>
</section>
<section>
<section>
<form id="checkoutForm" action="checkupdate.php"method="post">
    <?php   
        $sql = "SELECT 
            c.product_name,
            c.product_desc,
            c.product_var,
            c.product_price,
            c.product_img,
            c.quantity,
            c.subtotal,
            u.first_name,
            u.last_name,
            u.phone_num,
            u.baranggay,
            u.municipality,
            u.landmark,
            p.product_id,
            jp.jstock AS junior_stock,
            mp.mstock AS mega_stock
        FROM 
            cart c
        JOIN 
            user_details u ON c.user_id = u.user_id
        LEFT JOIN 
            product p ON c.product_name = p.product_name
        LEFT JOIN 
            junior_product jp ON p.product_id = jp.product_id
        LEFT JOIN 
            mega_product mp ON p.product_id = mp.product_id
        WHERE 
            c.user_id = $id;";

        $result = $conn->query($sql);
        $cartEmpty = $result->num_rows == 0; 
        $sp = 30;
        $total = 0;
        while ($row = $result->fetch_assoc()) {
            $total += $row['subtotal'];
    ?>
        <div class="che">
            <div class="chimg">
                <img src="Admin/img/<?php echo $row['product_img']; ?>" alt="Product Image">
            </div>
            <div class="chpro">
                <h1><?php echo $row['product_name']; ?></h1>
                <h2><?php echo $row['product_desc']; ?></h2>
                <h3>Variation: <?php echo $row['product_var']; ?></h3>
            </div>
            <div class="chprice">
                <p>Price</p>
                <h1>₱<?php echo $row['product_price']; ?></h1>
            </div>
            <div class="chquan">
                <p>Quantity</p>
                <h1><?php echo $row['quantity']; ?></h1>
            </div>
            <div class="chtot">
                <p>Total</p>
                <h1>₱<?php echo $row['subtotal']; ?></h1>
            </div>
            <input type="hidden" name="user_id[]" value="<?php echo $id; ?>">
            <input type="hidden" name="product_name[]" value="<?php echo $row['product_name']; ?>">
            <input type="hidden" name="product_var[]" value="<?php echo $row['product_var']; ?>">
            <input type="hidden" name="product_img[]" value="<?php echo $row['product_img']; ?>">
            <input type="hidden" name="quantity[]" value="<?php echo $row['quantity']; ?>">
            <input type="hidden" name="product_price[]" value="<?php echo $row['product_price']; ?>">
            <input type="hidden" name="subtotal[]" value="<?php echo $row['subtotal']; ?>">
        </div>
    <?php  }
    ?>
    <?php if (!$cartEmpty): ?> <!-- Check if the cart is not empty -->
        <div class="ch">
            <h1 style="font-size: 30px; font-weight: normal; margin-left: 1500px;">Shipping Fee: ₱30</h1>
            <h1 style="font-size: 30px; font-weight: normal; margin-left: 1510px; margin-top: -30px;">Payment Method: <br>
            <span style="font-weight: 500; margin-left: -65px;">Cash on Delivery  (COD)</span></h1>
            <h2 id="totalcheck">Total Purchase: ₱ <?php echo $total + $sp; ?> </h2>
            <button type="submit" class="checkout">Place Order</button>
        </div>
    </div>
    <?php endif; ?>
</form>


<?php

include 'connect.php';

if (!isset($_SESSION['id'])) {
    exit("User not logged in");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_SESSION['id'];
    $status = "Pending"; 

    if (isset($_POST['product_name']) && is_array($_POST['product_name']) && 
        isset($_POST['user_id']) && is_array($_POST['user_id'])) {

        $errors = [];

        for ($i = 0; $i < count($_POST['product_name']); $i++) {
            $uid = mysqli_real_escape_string($conn, $_POST['user_id'][$i]);
            $pname = mysqli_real_escape_string($conn, $_POST['product_name'][$i]);
            $pvar = mysqli_real_escape_string($conn, $_POST['product_var'][$i]);
            $pimg = mysqli_real_escape_string($conn, $_POST['product_img'][$i]);
            $pquan = mysqli_real_escape_string($conn, $_POST['quantity'][$i]);
            $pprice = mysqli_real_escape_string($conn, $_POST['product_price'][$i]);
            $subtotal = mysqli_real_escape_string($conn, $_POST['subtotal'][$i]);

            $sql = "INSERT INTO `order_details`(`user_id`, `product_name`, `product_var`, `product_img`, `quantity`, `product_price`, `sub_total`, `order_status`) VALUES 
                    ('$uid', '$pname', '$pvar', '$pimg', '$pquan', '$pprice', '$subtotal', '$status')";

            if ($conn->query($sql) !== TRUE) {
                $errors[] = "Error: " . $conn->error;
            }
            
            $updateStockSql = "UPDATE " . ($pvar == 'Junior' ? 'junior_product' : 'mega_product') . " 
                               SET " . ($pvar == 'Junior' ? 'jstock' : 'mstock') . " = " . ($pvar == 'Junior' ? 'jstock' : 'mstock') . " - $pquan 
                               WHERE product_id IN (SELECT product_id FROM product WHERE product_name = '$pname')";
            
            if ($conn->query($updateStockSql) !== TRUE) {
                $errors[] = "Error updating stock: " . $conn->error;
            }
        }

        if (empty($errors)) {
            $clearCartSql = "DELETE FROM cart WHERE user_id = '$id'";
            if ($conn->query($clearCartSql) === TRUE) {
                echo "Order placed successfully";
            } else {
                echo "Error clearing cart: " . $conn->error;
            }
        } else {
            echo implode("\\n", $errors);
        }
    } else {
        echo "No products found in the form submission.";
    }
} else {
    echo "Invalid request method";
}
?>


</section>

<div class="modal" id="myModal">
    <div class="modal-content">
        <span class="close" id="closeReceiptModal">&times;</span>
        <p>Ordered successfully!</p>
        <img src="img/check.png" alt="">
    </div>
</div>

<script>
document.getElementById("checkoutForm").addEventListener("submit", function(event) {
    event.preventDefault(); // Prevent the default form submission

    var form = event.target;
    var formData = new FormData(form);

    fetch('checkupdate.php', {
        method: 'POST',
        body: formData
    }).then(response => response.text())
    .then(data => {
        if (data.includes("Order placed successfully")) {
            // Show the modal
            document.getElementById("myModal").style.display = "block";
        } else {
            alert(data); // Show error message if any
        }
    }).catch(error => {
        console.error("Error:", error);
    });
});

var modal = document.getElementById("myModal");

document.getElementById("closeReceiptModal").onclick = function() {
    modal.style.display = "none";
    window.location.href = "index.php";
};

// Close the modal when the user clicks outside of it
window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
        window.location.href = "index.php";
    }
};
</script>
</body>
</html>
