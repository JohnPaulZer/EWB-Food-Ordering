<?php
session_start();
include 'admin/connect.php';

$error = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM user_details WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_name'] = $row['first_name']; 
            $_SESSION['id'] = $row['user_id']; 
            $message = "LogIn Successful!";
        
            $encodedMessage = urlencode($message);
            
            echo "<script>
                    alert('$message');
                    window.location.href = 'index.php?message=$encodedMessage';
                </script>";
            exit();
        } else {
            $error = "Invalid email or password. Please try again.";
        }
    } else {
        $error = "Invalid email or password. Please try again.";
    }
}

$conn->close();
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User</title>
    <link rel="stylesheet" href="user.css">
    <link rel="icon" href="img/logo2.png" type="image/x-icon">
</head>
<body>
    <div class="container" id="container">
        <div class="form-container sign-up-container">
            
                <form action="signup.php" method="POST">
                <h1>Sign Up</h1>

                <input type="text" name="first_name" placeholder="First Name" style="font-size: 15px;" required/>
                <input type="text" name="last_name" placeholder="Last Name" style="font-size: 15px;" required/>
                <input type="number" name="phone_num" placeholder="Phone Number" style="font-size: 15px;" required/>

                <div class="adds">

                    <label for="Baranggay">Baranggay:</label><br>
                    <select id="baranggay" name="baranggay">
                        <option value="Choose" disabled selected>Choose</option>
                        <option value="North Centro">North Centro</option>
                        <option value="South Centro">South Centro</option>
                        <option value="Impig">Impig</option>
                        <option value="Alteza">Alteza</option>
                        <option value="Bolo Norte">Bolo Norte</option>
                        <option value="Bolo Sur">Bolo Sur</option>
                        <option value="Calagbangan">Calagbangan</option>
                        <option value="South Villazar">South Villazar</option>
                        <option value="North Villazar">North Villazar</option>
                        <option value="Sooc">Sooc</option>
                    </select>
                </div>

                    
                <div class="addss">
                    <label for="Municipality">Municipality:</label><br>
                    <select id="municipality" name="municipality">
                        <option value="Choose" disabled selected>Choose</option>
                        <option value="Sipocot">Sipocot</option>
                        <option value="Lupi">Lupi</option>
                    </select>
                    </div>

                <input type="text" name="landmark" placeholder="Specific address/Landmark" style="margin-top: -30px; font-size: 15px;" required/>

                <input type="email" name="email" placeholder="Email" style="font-size: 15px;" required/>
                <input type="password" name="password" placeholder="Password" style="font-size: 15px;" required/>
                <button >Sign Up</button>
            </form>
        </div>
        <div class="form-container sign-in-container">
            <form method="POST">
                <h1>Sign In</h1>
                <input type="email" name="email" placeholder="Email" required/>
                <input type="password" name="password" placeholder="Password" required/>
                <?php if(isset($error) && $error !== ""): ?>
                    <div class="error"><?php echo $error; ?></div>
                <?php endif; ?>
                <button>Log in</button>
            </form>
        </div>
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <img src="img/log.png" alt="">
                    <h1>Welcome Back!</h1>
                    <p>To keep connected with us please login with your personal account</p>
                    <button class="ghost" id="signIn">← Log In</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <img src="img/logo.png" alt="Welcome Image">
                    <h1>Welcome to Explosive Burger Sipocot</h1>
                    <p>Eat, Enjoy, Smile</p>
                    <button class="ghost" id="signUp">Sign Up →</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        const signUpButton = document.getElementById('signUp');
        const signInButton = document.getElementById('signIn');
        const container = document.getElementById('container');

        signUpButton.addEventListener('click', () => {
            container.classList.add('right-panel-active');
        });

        signInButton.addEventListener('click', () => {
            container.classList.remove('right-panel-active');
        });

    </script>
</body>
</html>
