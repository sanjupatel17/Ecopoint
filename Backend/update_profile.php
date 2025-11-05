<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: ../Frontend/login.php");
  exit();
}

$user_id = $_SESSION['user_id'];
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$bio = $_POST['bio'] ?? '';
$phone = $_POST['phone'] ?? '';
$location = $_POST['location'] ?? '';

// Update core user info
$stmt1 = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
$stmt1->bind_param("ssi", $name, $email, $user_id);
$stmt1->execute();

// Check if profile already exists
$check = $conn->prepare("SELECT id FROM user_profile WHERE user_id=?");
$check->bind_param("i", $user_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
  // Update existing profile
  $stmt2 = $conn->prepare("UPDATE user_profile SET bio=?, phone=?, location=? WHERE user_id=?");
  $stmt2->bind_param("sssi", $bio, $phone, $location, $user_id);
  $stmt2->execute();
} else {
  // Insert new profile record
  $stmt2 = $conn->prepare("INSERT INTO user_profile (user_id, bio, phone, location) VALUES (?, ?, ?, ?)");
  $stmt2->bind_param("isss", $user_id, $bio, $phone, $location);
  $stmt2->execute();
}

// Redirect back
header("Location: ../Frontend/profile.php?updated=1");
exit();
?>
