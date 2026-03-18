<?php
include 'connect.php';

if (isset($_GET['side_id'])) {
    $side_id = $_GET['side_id'];

    $sql = "DELETE FROM `sideproduct` WHERE side_id='$side_id'";
       
    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Record Deleted Successfully');
                window.location.href = 'viewprodside.php';
              </script>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }

    $conn->close();
}
?>
