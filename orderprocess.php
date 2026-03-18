<?php
session_start();
include 'connect.php';

$id = $_SESSION['id'];
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ordernow'])) {
   
    $product_id = $conn->real_escape_string($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    $product_var = $conn->real_escape_string($_POST['product_var']);
    $pprice = $conn->real_escape_string($_POST['product_price']);
    $pimg = $conn->real_escape_string($_POST['product_img']);
    $pquan = $conn->real_escape_string($_POST['quantity']);
    $productName = $conn->real_escape_string($_POST['product_name']);
    $subtotal = $conn->real_escape_string($_POST['subtotal']);
    $status = "pending";

    
    if ($product_var !== 'Junior' && $product_var !== 'Mega') {
        echo "Invalid product variant.";
        exit();
    }


    $stock = 0;
    if ($product_var === 'Junior') {
        $sql = "SELECT jstock FROM junior_product WHERE product_id = '$product_id'";
    } elseif ($product_var === 'Mega') {
        $sql = "SELECT mstock FROM mega_product WHERE product_id = '$product_id'";
    }

    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stock = ($product_var === 'Junior') ? $row['jstock'] : $row['mstock'];

       
        if ($stock < $quantity) {
            echo "<script>alert('Insufficient stock.');
            window.location.href = 'menu.php'; // Redirect to the menu page
            </script>";
            exit();
        }

       
        if ($product_var === 'Junior') {
            $newStock = $stock - $quantity;
            $updateSql = "UPDATE junior_product SET jstock = '$newStock' WHERE product_id = '$product_id'";
        } elseif ($product_var === 'Mega') {
            $newStock = $stock - $quantity;
            $updateSql = "UPDATE mega_product SET mstock = '$newStock' WHERE product_id = '$product_id'";
        }
        // Execute the update query
        if ($conn->query($updateSql) === TRUE) {
            // Stock updated successfully
            // echo "<script>alert('Stock updated successfully.');
            // </script>";
        } else {
            echo "Error updating stock: " . $conn->error;
            exit();
        }

        $insertSql = "INSERT INTO `order_details`(`user_id`, `product_name`, `product_var`, `product_img`, `quantity`, `product_price`, `sub_total`, `order_status`) VALUES 
        ('$id', '$productName', '$product_var', '$pimg', '$quantity', '$pprice', '$subtotal', '$status')";

        if ($conn->query($insertSql) === TRUE) {
        // Open the order confirmation modal
        // echo "<script>
        //     document.getElementById('myModal').style.display = 'block';
        //     </script>";
        echo "<script>alert('Order Confirmed.');
        window.location.href = 'index.php'; // Redirect to the index page
        </script>";
        exit();
        } else {
        echo "Error inserting order details: " . $conn->error;
        }




    } else {
        echo "Product not found.";
    }
} else {
    echo "Invalid request.";
}
?>
