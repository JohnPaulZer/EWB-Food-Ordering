<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer List</title>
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
        <h1>Customer List</h1>
    </div>

    <div class="container" style="border:1px solid black; margin-top:50px; border-radius:10px; padding:20px;">
        <table id="pro" class="table table-bordered table-striped" style="width:100%; margin-top: 20px; border:2px solid black;">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Phone Number</th>
                    <th>Municipality</th>
                    <th>Barangay</th>
                    <th>Landmark</th>
                    <th>Email</th>
                    <th>Date Registered</th>

                </tr>
            </thead>
            <tbody>
                <?php
                include 'connect.php';

                $sql = "SELECT user_id, first_name, last_name, phone_num, municipality, baranggay, landmark, email, date_reg FROM user_details";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['user_id']}</td>
                                <td>{$row['first_name']}</td>
                                <td>{$row['last_name']}</td>
                                <td>{$row['phone_num']}</td>
                                <td>{$row['municipality']}</td>
                                <td>{$row['baranggay']}</td>
                                <td>{$row['landmark']}</td>
                                <td>{$row['email']}</td>
                                <td>{$row['date_reg']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align: center;'>No registered customers found</td></tr>";
                }

                $conn->close();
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
    $(document).ready(function () {
        $('#pro').DataTable({
            paging: true, // Enable pagination
            lengthMenu: [5, 10, 50, 100], // Define the options for entries per page
            searching: true, // Enable search box
            ordering: true // Enable column sorting
        });
    });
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
