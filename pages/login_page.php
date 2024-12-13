<?php
session_start();
include '../includes/dbconf.php';
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Query to fetch user credentials
    $stmt = $conn->prepare("SELECT id, name, role FROM userlogins WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Set session variables
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['email'] = $email;
        $_SESSION['role'] = $row['role']; // Save role in session

        // Redirect to mainpage
        header("Location: " . FILEPATH_MAIN_PAGE);
        exit();
    } else {
        echo "<script>alert('Invalid email or password. Please try again.');</script>";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>
    <link rel="stylesheet" href="/web242/Assigment/assets/css/login&signup_styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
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
            <center><a href="<?php echo FILEPATH_SIGNUP; ?>" class="white-text">Don't have an account? Sign up</a></center>
        </form>
    </div>
</body>
</html>
