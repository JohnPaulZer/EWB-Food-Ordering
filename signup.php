<?php
include 'admin/connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = $_POST['first_name'];
    $lastName = $_POST['last_name'];
    $phoneNumber = $_POST['phone_num'];
    $baranggay = $_POST['baranggay'];
    $municipality = $_POST['municipality'];
    $landmark = $_POST['landmark'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Hash the password for security
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert user details into the database
    $sql = "INSERT INTO user_details (first_name, last_name, phone_num, baranggay, municipality, landmark, email, password) 
        VALUES ('$firstName', '$lastName', '$phoneNumber', '$baranggay', '$municipality', '$landmark', '$email', '$hashedPassword')";

    if ($conn->query($sql) === TRUE) {
        $message = "SignUp successful!";
        $encodedMessage = urlencode($message);
        echo "<script>
                alert('$message');
                window.location.href = 'user.php?message=$encodedMessage';
            </script>";
        exit();
    } else {
        $message = "User Not Found";
        $encodedMessage = urlencode($message);
        echo "<script>
                alert('$message');
                window.location.href = 'user.php?message=$encodedMessage';
            </script>";
        exit();
    }
}

$conn->close();
?>
