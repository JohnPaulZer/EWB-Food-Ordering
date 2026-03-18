<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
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
            <h1>Add Product</h1>
        </div>
        <div class="prd-container">
            <div class="prd-header">
                <h2>Product Info</h2>
            </div>
            <form action="" method="post" enctype="multipart/form-data">
                <div class="input-prd">
                    <div class="prdname">
                        <label for="prdname">Product Name:</label><br>
                        <input type="text" id="prdname" name="product_name" required>
                    </div>
                    <div class="prdprice">
                        <label for="prdprice">Mega Price:</label><br>
                        <input type="text" id="prdmegaprice" name="mprice" required>
                    </div>

                    <div class="prdprice">
                        <label for="prdprice">Junior Price:</label><br>
                        <input type="text" id="prdjrprice" name="jprice" required>
                    </div>

                    <div class="prdstock">
                        <label for="prdstock">Mega Stock:</label><br>
                        <input type="number" id="prdmegastock" name="mstock" required>
                    </div>

                    <div class="prdstock">
                        <label for="prdprice">Junior Stock:</label><br>
                        <input type="number" id="prdjrstock" name="jstock" required>
                    </div>


                    <div class="prddesc">
                        <label for="prddesc">Description:</label><br>
                        <textarea id="prddesc" name="product_desc" required></textarea>
                    </div>
                    <div class="prdfile">
                        <input type="file" id="productImage" accept="image/*" name="product_img" required>
                        <label for="productImage" id="uploadLabel">Upload Image</label>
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

                                
                                if (file.type.startsWith('image/')) {
                                    const img = document.createElement('img');
                                    img.src = URL.createObjectURL(file);
                                    img.onload = function() {
                                        URL.revokeObjectURL(this.src); 
                                    };
                                    fileInfo.appendChild(img);

                                   
                                    const uploadLabel = document.getElementById('uploadLabel');
                                    uploadLabel.style.display = 'none';
                                }
                            }
                        });
                    </script>

                    </script>

                   
                </div>

                <div class="btn-container">
                        <button type="submit" name="submit">Submit</button>
                    </div>
            </form>
        </div>
    </div>

    <?php
include 'connect.php';

if (isset($_POST['submit'])) {
    $pname = mysqli_real_escape_string($conn, $_POST['product_name']);
    $pdesc = mysqli_real_escape_string($conn, $_POST['product_desc']);
    $jprice = mysqli_real_escape_string($conn, $_POST['jprice']);
    $jstock = mysqli_real_escape_string($conn, $_POST['jstock']);
    $mprice = mysqli_real_escape_string($conn, $_POST['mprice']);
    $mstock = mysqli_real_escape_string($conn, $_POST['mstock']);

   
    $checkQuery = "SELECT * FROM product WHERE product_name='$pname'";
    $result = $conn->query($checkQuery);

    if ($result->num_rows > 0) {
        echo "<script>alert('This product already exists.');
              window.location.href='add.php';</script>";
    } else {
        if ($_FILES['product_img']['error'] === 4) {
            echo "<script>alert('Image does not exist')</script>";
        } else {
            $filename = $_FILES['product_img']['name'];
            $filesize = $_FILES['product_img']['size'];
            $tmpName = $_FILES['product_img']['tmp_name'];
            $validImageExtension = ['jpg', 'jpeg', 'png'];
            $imageExtension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if (!in_array($imageExtension, $validImageExtension)) {
                echo "<script>alert('Invalid Image Extension')</script>";
            } else if ($filesize > 10000000) {
                echo "<script>alert('The image is too large')</script>";
            } else {
                $newImageName = uniqid() . '.' . $imageExtension;
                move_uploaded_file($tmpName, 'img/' . $newImageName);

                // Start transaction
                $conn->begin_transaction();

                try {
                    // Insert into product table
                    $sql = "INSERT INTO product (product_name, description, product_img) 
                            VALUES ('$pname', '$pdesc', '$newImageName')";
                    if ($conn->query($sql) !== TRUE) {
                        throw new Exception("Error inserting into product table: " . $conn->error);
                    }

                    // Get the last inserted product_id
                    $product_id = $conn->insert_id;

                    // Insert into mega_product table
                    $sql = "INSERT INTO mega_product (product_id, mprice, mstock) 
                            VALUES ('$product_id', '$mprice', '$mstock')";
                    if ($conn->query($sql) !== TRUE) {
                        throw new Exception("Error inserting into mega_product table: " . $conn->error);
                    }

                    // Insert into junior_product table
                    $sql = "INSERT INTO junior_product (product_id, jprice, jstock) 
                            VALUES ('$product_id', '$jprice', '$jstock')";
                    if ($conn->query($sql) !== TRUE) {
                        throw new Exception("Error inserting into junior_product table: " . $conn->error);
                    }

                    // Commit transaction
                    $conn->commit();

                    echo "<script>alert('New product was successfully added!');
                          window.location.href='viewprod.php';</script>";
                } catch (Exception $e) {
                    // Rollback transaction if something goes wrong
                    $conn->rollback();
                    echo "Error: " . $e->getMessage();
                }
            }
        }
    }
    $conn->close();
}
?>

</body>
</html>
