<?php 
    // Database configuration
include '../includes/dbconf.php';
require_once '../includes/config.php';

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);
        $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm-password']);

        // Check if passwords match
        if ($password !== $confirm_password) {
            echo "<script>alert('Passwords do not match. Please try again.');</script>";
        } else {

            // with hashing the password
            //$hashed_password = password_hash($password, PASSWORD_DEFAULT);
            //$sql = "INSERT INTO userlogins (name, email, password) VALUES ('$name', '$email', '$hashed_password')";

            // Insert into database

            //without hashing the password
            $sql = "INSERT INTO userlogins (name, email, password) VALUES ('$name', '$email', '$password')";

            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('Sign-up successful!');</script>";
                // Redirect to login page
                header("Location: " . FILEPATH_LOGIN);
                exit();
            } else {
                echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
            }
        }
    }

    mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGN UP</title>
    <link rel="stylesheet" href="/web242/Assigment/assets/css/login&signup_styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
</head>
<body>
    <div class="signup-container">
        <h1>Sign Up</h1>
        <form action="" method="POST">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your full name" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>
            <div class="form-group">
                <label for="confirm-password">Confirm Password</label>
                <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm your password" required>
            </div>
            <br><br>
            <button type="submit" class="submit-btn">Sign Up</button>
            <br><br>
            <center><a href="<?php echo FILEPATH_LOGIN; ?>" class="white-text">Already have an account?</a></center>
        </form>
    </div>
</body>
</html>