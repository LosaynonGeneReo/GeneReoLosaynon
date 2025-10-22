<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $user_password = $_POST['user_password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if passwords match
    if ($user_password !== $confirm_password) {
        echo "<script>alert('Passwords do not match!');</script>";
    } else {
        // Check if user already exists
        $check_user = "SELECT * FROM tbluser WHERE full_name = '$full_name'";
        $result = $conn->query($check_user);

        if ($result->num_rows > 0) {
            echo "<script>alert('User already exists!');</script>";
        } else {
            // Hash the password
            $hashed_password = password_hash($user_password, PASSWORD_DEFAULT);

            // Insert new user
            $sql = "INSERT INTO tbluser (full_name, user_password) VALUES ('$full_name', '$hashed_password')";

            if ($conn->query($sql) === TRUE) {
                echo "<script>alert('Registration successful! Redirecting to login...');</script>";
                echo "<script>window.location='login.php';</script>";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav class="navbar">
        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="contact.html">Contact</a></li>
            <li><a href="login.php">Log In</a></li>
        </ul>
    </nav>
    
    <div class="login">
        <h2>Sign Up</h2>
        <form method="POST" action="signup.php">
            <input type="text" name="full_name" placeholder="Full Name" required>
            <input type="password" name="user_password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <button type="submit" class="btn">Sign Up</button>
        </form>
        <p><a href="login.php">Already have an account? Log In</a></p>
    </div>
    <footer>
        <p>&copy; 2025 Movie List</p>
    </footer>
</body>
</html>