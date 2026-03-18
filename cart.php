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
    <link rel="stylesheet" href="cart.css">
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
            <a href="#"><img src="img/cart.png" alt="Cart"><span><sup><?php echo $row_count ?></sup></span></a>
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
    <div class="cart-contain">
        <div class="head">
            <div class="head-ul">
               <p>Product</p>
            </div>
            <ul>
                <li>Unit Price</li>
                <li>Quantity</li>
                <li>Total Price</li>
                <li>Actions</li>
            </ul>
        </div>
    </div>
</section>
<section>
    <div class="prd-contain">
        
    <form action="checkupdate.php" method="POST">
    <?php
        $sql = "SELECT c.*, p.product_id, p.description AS product_desc, p.product_img, 
                jp.jstock, mp.mstock
                FROM cart c
                JOIN product p ON c.product_name = p.product_name
                LEFT JOIN junior_product jp ON p.product_id = jp.product_id
                LEFT JOIN mega_product mp ON p.product_id = mp.product_id
                WHERE c.user_id = '$id'";

        $result = $conn->query($sql);
        $cartEmpty = $result->num_rows == 0; 

        if ($cartEmpty) {
            echo "<div class='emptycart'>
                <p>Your cart is empty.</p>
                <img src='img/empty.png' alt='Empty Cart Image'>
            </div>";
        } else {
            while ($row = $result->fetch_assoc()) {
                $cart = $row['cart_id'];
                $pid = $row['product_id'];
                $pname = $row['product_name'];  
                $pdesc = $row['product_desc'];
                $pvar = $row['product_var'];
                $pprice = $row['product_price'];
                $pimg = $row['product_img'];
                $pquan = $row['quantity'];
                $sub = $row['subtotal'];
                $jstock = $row['jstock'];
                $mstock = $row['mstock'];
    ?>
    <div class="prd">
        <div class="cartimg">
            <img src="Admin/img/<?php echo $pimg ?>" alt="Burger Image">
        </div>

        <div class="divpro">
            <h1><?php echo $pname ?></h1>
            <h2><?php echo $pdesc ?></h2>
            <h3>Variation: <?php echo $pvar ?></h3>
        </div>
        <div class="unprice">
            <h1>₱ <?php echo $pprice ?></h1>
        </div>

        <div class="unquan">
            <button type="button" onclick="changeQuantity(this, -1, <?php echo $cart; ?>)">-</button>
            <input type="number" class="quantity" id="quantity_<?php echo $cart; ?>" name="quantity[<?php echo $cart; ?>]" value="<?php echo $pquan ?>" min="1" max="<?php echo $pvar == 'Junior' ? $jstock : $mstock ?>" unit-price="<?php echo $pprice ?>">
            <button type="button" onclick="changeQuantity(this, 1, <?php echo $cart; ?>)">+</button>
        </div>

        <div class="untot">
            <h1>₱ <?php echo $sub ?></h1>
        </div>

        <div class="delbut">       
        <a href="deletecart.php?cart_id=<?php echo $row['cart_id'];?>&user_id=<?php echo $id; ?>"><button type="button">Remove</button></a>
        </div>
    </div>
    <?php
            }
        }
    ?>

    <div class="checkouts">
        <div class="ch">
            <h1 id="totalcheck">Total: ₱ 0.00</h1>
            <button type="submit" class="checkout" name="update_cart_items">Check Out</button>
        </div>
    </div>
    </form>
</div>

</section>

<script>
function changeQuantity(button, quantitychange, cartId) {
    const input = document.getElementById('quantity_' + cartId);
    const currentValue = parseInt(input.value);
    const maxStock = parseInt(input.getAttribute('max'));
    const newValue = currentValue + quantitychange;

    if (newValue >= 1 && newValue <= maxStock) {
        input.value = newValue;
        updateSubtotal(input);
    }
}

function updateSubtotal(input) {
    const unitPrice = parseFloat(input.getAttribute('unit-price'));
    const quantity = parseInt(input.value);
    const subtotal = unitPrice * quantity;
    const subtotalElement = input.parentElement.nextElementSibling.querySelector('h1');
    subtotalElement.textContent = '₱ ' + subtotal;
    updateTotal();
}

function updateTotal() {
    const subtotalElements = document.querySelectorAll('.untot h1');
    let total = 0;
    subtotalElements.forEach(element => {
        total += parseFloat(element.textContent.replace('₱ ', ''));
    });

    document.getElementById('totalcheck').textContent = 'Total: ₱ ' + total;
}

document.addEventListener('DOMContentLoaded', () => {
    updateTotal();

    const cartEmpty = <?php echo $cartEmpty ? 'true' : 'false'; ?>;
    if (!cartEmpty) {
        document.querySelector('.checkouts').style.display = 'block';
    } else {
        document.querySelector('.checkouts').style.display = 'none'; // Hide the checkout button if cart is empty
    }
});
</script>


</body>
</html>

