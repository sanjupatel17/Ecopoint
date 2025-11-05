<?php
include 'db_connect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $password = trim($_POST['password']);

  // Hash password for security
  $hashed_password = password_hash($password, PASSWORD_DEFAULT);

  // Check if user already exists
  $checkQuery = "SELECT * FROM users WHERE email = '$email'";
  $checkResult = mysqli_query($conn, $checkQuery);

  if (mysqli_num_rows($checkResult) > 0) {
    // Redirect with error if user exists
    header("Location: ../Frontend/register.php?error=exists");
    exit();
  }

  // Insert new user
  $query = "INSERT INTO users (name, email, password_hash, eco_points, rank) 
            VALUES ('$name', '$email', '$hashed_password', 0, 0)";
  
  if (mysqli_query($conn, $query)) {
    // ✅ Do not auto-login, instead redirect to login page with success message
    header("Location: ../Frontend/login.php?registered=1");
    exit();
  } else {
    echo "Error: " . mysqli_error($conn);
  }
}
?>
