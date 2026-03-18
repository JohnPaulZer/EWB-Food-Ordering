<?php
include 'connect.php';

if (isset($_GET['user_id'])) {
    $id = $_GET['user_id'];
    $oid = $_GET['order_id'];

   $sql = "UPDATE `order_details` SET `order_status` = 'On Delivery' WHERE `order_id` = $oid AND `user_id` = $id";
   
    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Order status updated successfully.');
                window.location.href = 'orde.php'; // Change to your orders viewing page
              </script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }

    $conn->close();

   
}
?>
