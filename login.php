<?php 
    // Database configuration
    include "dbconf.php";

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);

        // Query to check user credentials
        $sql = "SELECT * FROM userlogins WHERE email = '$email' AND password = '$password'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            // Credentials are valid, redirect to nextpage.php
            header("Location: mainpage.php");
            exit();
        } else {
            // Invalid credentials, show the login page again with an error message
            echo "<script>alert('Invalid email or password. Please try again.');</script>";
        }
    }

    mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="login&signup_styles.css">
</head>
<body>
    <div class="signup-container">
        <h1>Login</h1>
        <form action="" method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>
            <br><br>
            <button type="submit" class="submit-btn">Login</button>
            <br><br>
            <center><a href="signup.php" class="white-text">Don't have an account? Sign up</a></center>
        </form>
    </div>
</body>
</html>
