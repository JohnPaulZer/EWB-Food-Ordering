<?php
include 'connect.php';

if (isset($_GET['cart_id']) && isset($_GET['user_id'])) {
    $cartid = $_GET['cart_id'];
    $userid = $_GET['user_id'];

    $sql= "DELETE FROM cart WHERE cart_id='$cartid' AND user_id='$userid'";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Cart items deleted successfully.');
                window.location.href = 'cart.php?item_removed=true';
              </script>";
        exit();
    } else {
        echo "Error deleting cart items: " . $conn->error;
    }

    $conn->close();
}
?>
