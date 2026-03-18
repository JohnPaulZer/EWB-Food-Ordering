<?php
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $email = $_POST["email"];
    $password = $_POST["password"];
    
    // Note: Using parameterized queries is highly recommended to prevent SQL injection
    $sql = "SELECT * FROM admin WHERE username = '$email' AND password = '$password'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        
        $message = "Login successful!";
        
        $encodedMessage = urlencode($message);
        
        echo "<script>
                alert('$message');
                window.location.href = 'index.php?message=$encodedMessage';
              </script>";
        exit();
    } else {
        $error = "Invalid email or password. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="icon" href="img/logo2.png" type="image/x-icon">
    <link rel="stylesheet" href="admincss.css">
</head>
<body>
    <div class="container">
        <div class="image-container">
            <img src="img/log.png" alt="">
        </div>
        <div class="form-container">
            <h2>ADMIN LOGIN</h2>
            <form method="post">
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Email">
                </div>
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Password">
                </div>
                <?php if(isset($error)): ?>
                    <div class="error"><?php echo $error; ?></div>
                <?php endif; ?>
                <button type="submit" class="login-btn">LOGIN</button>
            </form>
            
        </div>
    </div>
</body>
</html>
