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

            $sql = "SELECT `side_id`, `side_name`, `side_desc`, `side_price`, `side_stock`, `side_img` FROM `sideproduct` 
            WHERE `side_id` = '".$_GET['side_id']."'";
                $result = $conn->query($sql);

            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    $side_id = $row['side_id'];
                    $sname = $row['side_name'];
                    $sdesc = $row['side_desc'];
                    $side_price = $row['side_price'];
                    $side_img = $row['side_img'];
                    
                   
                  
                }
            } else {
                echo "0 results";
            }
            $conn->close();
            ?>

            <div class="input-prd">
                <form action="sideupdate.php?action=UpdateInfo&side_id=<?php echo $side_id;?>" method="post" enctype="multipart/form-data">
                <div class="prdname">
                        <label for="prdname">Side Product Name:</label><br>
                        <input type="text" id="prdname" name="side_name" value="<?php echo $sname;?>" required>
                    </div>
                    <div class="prdprice" style="margin-top: 20px;">
                        <label for="prdprice">Price:</label><br>
                        <input type="text" id="prdprice" name="side_price" value="<?php echo $side_price;?>" required>
                    </div>

                    <div class="prdstock" style="margin-top: 153px;">
                        <label for="prdstock">Stock:</label><br>
                        <input type="number" id="stock" name="side_stock" value="0" required>
                    </div>

                    <div class="prddesc">
                        <label for="prddesc">Description:</label><br>
                        <textarea id="prddesc" name="side_desc"  required><?php echo $sdesc;?></textarea>
                    </div>
                    <div class="prdfile">
                        <input type="file" id="productImage" accept="image/*" name="side_img" >
                        <label for="productImage" id="uploadLabel">Upload Image</label>
                        <input type="hidden" name="current_img" value="<?php echo $side_img; ?>">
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
    $side_id = isset($_GET['side_id']) ? $_GET['side_id'] : "";
    $action = isset($_GET['action']) ? $_GET['action'] : "";

    if ($action == "UpdateInfo") {
        $side_name = mysqli_real_escape_string($conn, $_POST['side_name']);
        $side_desc = mysqli_real_escape_string($conn, $_POST['side_desc']);
        $current_img = mysqli_real_escape_string($conn, $_POST['current_img']);
        $side_price = mysqli_real_escape_string($conn, $_POST['side_price']);
        $side_stock = mysqli_real_escape_string($conn, $_POST['side_stock']);

        // Handle image upload
        if ($_FILES['side_img']['error'] === 4) {
            $side_img = $current_img;
        } else {
            $filename = $_FILES['side_img']['name'];
            $filesize = $_FILES['side_img']['size'];
            $tmpName = $_FILES['side_img']['tmp_name'];

            $validImageExtension = ['jpg', 'jpeg', 'png'];
            $imageExtension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if (!in_array($imageExtension, $validImageExtension)) {
                echo "<script>alert('Invalid Image Extension');</script>";
                $side_img = $current_img;
            } else if ($filesize > 10000000) {
                echo "<script>alert('The image is too large');</script>";
                $side_img = $current_img;
            } else {
                $newImageName = uniqid() . '.' . $imageExtension;
                move_uploaded_file($tmpName, 'img/' . $newImageName);
                $side_img = $newImageName;
            }
        }

        // Retrieve current stock
        $sql_current_stock = "SELECT side_stock FROM sideproduct WHERE side_id = '$side_id'";
        $result_current_stock = $conn->query($sql_current_stock);
        if ($result_current_stock->num_rows > 0) {
            $row_current_stock = $result_current_stock->fetch_assoc();
            $current_stock = $row_current_stock['side_stock'];
        } else {
            echo "<script>alert('Failed to retrieve current stock');</script>";
            exit();
        }

        // Calculate new stock
        $new_stock = $current_stock + $side_stock;

        // Update the side product table
        $sql_update = "UPDATE sideproduct SET 
                        side_name = '$side_name',  
                        side_desc = '$side_desc',
                        side_img = '$side_img',
                        side_price = '$side_price',
                        side_stock = '$new_stock'
                       WHERE side_id = '$side_id'";

        if ($conn->query($sql_update) === TRUE) {
            echo "<script>alert('Side product updated successfully');</script>";
        } else {
            echo "<script>alert('Error updating side product: " . $conn->error . "');</script>";
        }
    }
}
?>

