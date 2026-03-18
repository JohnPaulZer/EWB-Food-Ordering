<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Load Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Load DataTables CSS -->
    <link href="https://cdn.datatables.net/2.0.7/css/dataTables.bootstrap5.css" rel="stylesheet">
    <!-- Load your custom CSS -->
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
            <h1>Product List</h1>
        </div>

        <div class="container" style="min-width: 1550px; border:1px solid black; margin-top:50px; border-radius:10px; padding:20px; margin-bottom: 70px;">
            <table id="pro" class="table table-bordered table-stripe">
                <thead>
                    <tr>
                        <th style="text-align: center;">Side Id</th>
                        <th style="text-align: center;">Product Name</th>
                        <th style="text-align: center;">Description</th>
                        <th style="text-align: center;">Price</th>
                        <th style="text-align: center;">Stock</th>
                        <th style="text-align: center;">Image</th>
                        <th style="text-align: center;">Action</th>
                
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include 'connect.php';

                    $sql = "SELECT * from sideproduct";
                             $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $side_id = $row['side_id'];
                            $side_name = $row['side_name'];
                            $desc = $row['side_desc'];
                            $sprice = $row['side_price'];
                            $sstock = $row['side_stock'];
                            $simg = $row['side_img'];
                            
                          
                            
                    ?>
                            <tr>
                                <td style="text-align: center;"><?php echo $side_id ?></td>
                                <td><?php echo $side_name ?></td>
                                <td><?php echo $desc ?></td>
                                <td style="text-align: center;"> ₱<?php echo $sprice ?></td>
                                <td style="text-align: center;"><?php echo $sstock ?></td>
                                <td style="text-align: center;"><img src="img/<?php echo $simg ?>" style="width:150px; height:150px;"></td>
                                <td style="text-align: center;">
                                    <a href="sideupdate.php?side_id=<?php echo $row['side_id'] ?>"><button type="button" style="width:45%; height:35px; border-radius:5px; background-color:lightgreen; font-weight:bold; margin-right: 5px; font-size: 13px;">Update</button></a>
                                    <button type="button" onclick="deleteme(<?php echo $row['side_id'] ?>)" style="width:45%; height:35px; border-radius:5px; background-color:red; font-weight:bold; font-size: 13px;">Delete</button>
                                </td>
                            </tr>
                    <?php
                        }
                    }
                    ?>
                </tbody>

            </table>
        </div>
    </div>

    <!-- Load jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Load DataTables JavaScript -->
    <script src="https://cdn.datatables.net/2.0.7/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.0.7/js/dataTables.bootstrap5.js"></script>
    <!-- Load Bootstrap JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <script>
        // Initialize DataTable with options
        $(document).ready(function() {
            $('#pro').DataTable({
                paging: true, // Enable pagination
                lengthMenu: [5, 10, 50, 100], // Define the options for entries per page
                searching: true, // Enable search box
                ordering: true // Enable column sorting
            });
        });

        // JavaScript function to handle delete action
        function deleteme(side_id) {
            if (confirm("Are you sure you want to delete this product?")) {
                window.location.href = 'sidedelete.php?side_id=' + side_id;
            }
        }
    </script>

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
