<?php
include 'connect.php';

if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];


    $sql_product = "DELETE FROM `product` WHERE product_id='$product_id'";
    
 
    $sql_junior_product = "DELETE FROM `junior_product` WHERE product_id='$product_id'";
    
  
    $sql_mega_product = "DELETE FROM `mega_product` WHERE product_id='$product_id'";

   
    if ($conn->query($sql_product) === TRUE && 
        $conn->query($sql_junior_product) === TRUE && 
        $conn->query($sql_mega_product) === TRUE) {
        echo "<script>
                alert('Record Deleted Successfully');
                window.location.href = 'viewprod.php';
              </script>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }

    $conn->close();
}
?>
