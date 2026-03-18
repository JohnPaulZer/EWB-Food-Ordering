<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="icon" href="img/logo2.png" type="image/x-icon">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
        <a class="logo" href="index.php"><img src="img/logo.png" alt=""></a>
        <nav class="navbar">
            <button class="logoutbtn" onclick="confirmLogout()">Logout</button>
        </nav>

        <script>
            function confirmLogout() {
                // Display confirmation dialog
                if (confirm("Are you sure you want to log out?")) {
                    // If user confirms, redirect to admin.php
                    window.location.href = "admin.php";
                } else {
                    // If user cancels, do nothing
                    return false;
                }
            }
        </script>

    </header>

    <nav class="second-navbar">
        <a href="add.php">Add Product</a>
        <a href="orde.php">Order Details</a>
        <a href="viewprod.php">View/Edit Product</a>
        <a href="registered.php">Registered Customer</a>
    </nav>
    <div class="section2">
        <div class="dashboard-title">
            <h1>Update Product</h1>
        </div>
        <div class="prd-container">
            <div class="prd-header">
                <h2>Product Info</h2>
            </div>

            <?php
            include 'connect.php';

            $sql = "SELECT p.product_id, p.product_name, p.description, p.product_img,
                      jp.jprice AS junior_price, 
                         mp.mprice AS mega_price 
                    FROM product p
                 LEFT JOIN junior_product jp ON p.product_id = jp.product_id
                LEFT JOIN mega_product mp ON p.product_id = mp.product_id
                WHERE p.product_id = '".$_GET['product_id']."'";

                $result = $conn->query($sql);

            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    $product_id = $row['product_id'];
                    $product_name = $row['product_name'];
                    $description = $row['description'];
                    $product_img = $row['product_img'];
                    $junior_price = $row['junior_price'];
                    $mega_price = $row['mega_price'];
                   
                  
                }
            } else {
                echo "0 results";
            }
            $conn->close();
            ?>

            <div class="input-prd">
                <form action="update.php?action=UpdateInfo&product_id=<?php echo $product_id;?>" method="post" enctype="multipart/form-data">
                    <div class="prdname">
                        <input type="hidden" name="id" value="<?php echo $product_id;?>">
                        <label for="prdname">Product Name:</label><br>
                        <input type="text" id="prdname" name="product_name" value="<?php echo $product_name; ?>" required>
                    </div>

                    <div class="prdprice">
                        <label for="prdprice">Mega Price:</label><br>
                        <input type="text" id="prdmegaprice" name="mprice" value="<?php echo $mega_price;?>"  required>
                    </div>

                    <div class="prdprice">
                        <label for="prdprice">Junior Price:</label><br>
                        <input type="text" id="prdjrprice" name="jprice" value="<?php echo $junior_price;?>" required>
                    </div>

                    <div class="prdstock">
                        <label for="prdstock">Mega Stock:</label><br>
                        <input type="number" id="prdmegastock" name="mstock" value="0">
                    </div>

                    <div class="prdstock">
                        <label for="prdprice">Junior Stock:</label><br>
                        <input type="number" id="prdjrstock" name="jstock" value="0">
                    </div>


                    <div class="prddesc">
                        <label for="prddesc">Description:</label><br>
                        <textarea id="prddesc" name="description" required><?php echo $description; ?></textarea>
                    </div>
                    
                    <div class="prdfile">
                        <label for="productImage" id="uploadLabel">Upload Image:</label><br>
                        <img src="img/<?php echo $product_img; ?>" alt="Product Image" style="width:100px; height:auto; display:none;"><br>
                        <input type="file" id="productImage" accept="image/*" name="product_img">
                        <input type="hidden" name="current_img" value="<?php echo $product_img; ?>">
                        <div id="fileInfo"></div>
                    </div>

                    <script>
                        document.getElementById('productImage').addEventListener('change', function(event) {
                            const fileInfo = document.getElementById('fileInfo');
                            fileInfo.innerHTML = ''; // Clear any existing content

                            const file = event.target.files[0];
                            if (file) {
                                const fileName = document.createElement('p');
                                fileName.textContent = `File Name: ${file.name}`;
                                fileInfo.appendChild(fileName);

                                // Check if the uploaded file is an image
                                if (file.type.startsWith('image/')) {
                                    const img = document.createElement('img');
                                    img.src = URL.createObjectURL(file);
                                    img.onload = function() {
                                        URL.revokeObjectURL(this.src); // Release memory
                                    };
                                    fileInfo.appendChild(img);

                                    // Remove the "Upload Image" text
                                    const uploadLabel = document.getElementById('uploadLabel');
                                    uploadLabel.style.display = 'none';
                                }
                            }
                        });
                    </script>
                    <div class="btn-container">
                        <button type="submit" name="update" style="cursor:pointer;">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        function toggleDropdown() {
            var dropdownContent = document.getElementById("dropdown-content");
            dropdownContent.style.display === "block" ? dropdownContent.style.display = "none" : dropdownContent.style.display = "block";
        }

        function toggleDropdownview() {
            var dropdownContent = document.getElementById("dropdown-contentview");
            dropdownContent.style.display === "block" ? dropdownContent.style.display = "none" : dropdownContent.style.display = "block";
        }
    </script>
</body>
</html>


<?php
include 'connect.php';

if (isset($_POST['update'])) {
    $product_id = isset($_GET['product_id']) ? $_GET['product_id'] : "";
    $action = isset($_GET['action']) ? $_GET['action'] : "";

    if ($action == "UpdateInfo") {
        $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $current_img = mysqli_real_escape_string($conn, $_POST['current_img']);
        $jprice = mysqli_real_escape_string($conn, $_POST['jprice']);
        $mprice = mysqli_real_escape_string($conn, $_POST['mprice']);
        $jstock = mysqli_real_escape_string($conn, $_POST['jstock']);
        $mstock = mysqli_real_escape_string($conn, $_POST['mstock']);
      


        // Handle image upload
        if ($_FILES['product_img']['error'] === 4) {
            $product_img = $current_img;
        } else {
            $filename = $_FILES['product_img']['name'];
            $filesize = $_FILES['product_img']['size'];
            $tmpName = $_FILES['product_img']['tmp_name'];

            $validImageExtension = ['jpg', 'jpeg', 'png'];
            $imageExtension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if (!in_array($imageExtension, $validImageExtension)) {
                echo "<script>alert('Invalid Image Extension');</script>";
                $product_img = $current_img;
            } else if ($filesize > 10000000) {
                echo "<script>alert('The image is too large');</script>";
                $product_img = $current_img;
            } else {
                $newImageName = uniqid() . '.' . $imageExtension;
                move_uploaded_file($tmpName, 'img/' . $newImageName);
                $product_img = $newImageName;
            }
        }

        // Retrieve current stock for the selected product
        $sql_current_stock = "SELECT jstock, mstock FROM junior_product jp 
                              INNER JOIN mega_product mp ON jp.product_id = mp.product_id 
                              WHERE jp.product_id = '$product_id'";

        $result_current_stock = $conn->query($sql_current_stock);
        if ($result_current_stock->num_rows > 0) {
            $row_current_stock = $result_current_stock->fetch_assoc();
            $current_junior_stock = $row_current_stock['jstock'];
            $current_mega_stock = $row_current_stock['mstock'];
           

        } else {
            echo "<script>alert('Failed to retrieve current stock');</script>";
            exit(); // Exit if failed to retrieve current stock
        }

        // Update product details with or without new image in product table
        $sql_product = "UPDATE `product` 
                        SET `product_name`='$product_name', 
                            `description`='$description', 
                            `product_img`='$product_img' 
                        WHERE `product_id` = '$product_id'";

        // Update price and stock in junior_product table
        $new_junior_stock = $current_junior_stock + $jstock; // Add to current stock
        $sql_junior = "UPDATE `junior_product` 
                       SET `jprice`='$jprice', 
                           `jstock`='$new_junior_stock' 
                       WHERE `product_id` = '$product_id'";

        // Update price and stock in mega_product table
        $new_mega_stock = $current_mega_stock + $mstock; // Add to current stock
        $sql_mega = "UPDATE `mega_product` 
                     SET `mprice`='$mprice', 
                         `mstock`='$new_mega_stock' 
                     WHERE `product_id` = '$product_id'";

        // Execute all update queries
        if ($conn->query($sql_product) === TRUE && 
            $conn->query($sql_junior) === TRUE && 
            $conn->query($sql_mega) === TRUE) {
            echo "<script>alert('Product details were successfully updated!');
                  window.location.href='viewprod.php';</script>";
        } else {
            echo "Error: " . $sql_product . "<br>" . $conn->error;
            echo "Error: " . $sql_junior . "<br>" . $conn->error;
            echo "Error: " . $sql_mega . "<br>" . $conn->error;
        }

        $conn->close();
    }
}
?>
