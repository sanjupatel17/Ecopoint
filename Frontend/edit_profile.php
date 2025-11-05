<?php
session_start();
include '../Backend/db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user info + profile details
$stmt = $conn->prepare("
  SELECT u.name, u.email, up.bio, up.phone, up.location
  FROM users u
  LEFT JOIN user_profile up ON u.id = up.user_id
  WHERE u.id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Profile | Eco Point</title>
  <style>
    body {
      font-family: "Poppins", sans-serif;
      background-color: #f5fff5;
      margin: 0;
    }
    header {
      background-color: #145A32;
      color: white;
      text-align: center;
      padding: 15px;
      font-size: 24px;
    }
    .container {
      max-width: 600px;
      background: white;
      margin: 50px auto;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
    }
    h2 {
      text-align: center;
      color: #145A32;
    }
    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
      color: #145A32;
    }
    input, textarea {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #58D68D;
      border-radius: 8px;
      font-size: 16px;
    }
    button {
      display: block;
      width: 100%;
      background: #145A32;
      color: white;
      border: none;
      padding: 12px;
      margin-top: 20px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
    }
    button:hover {
      background: #0E3D21;
    }
    a.back-link {
      display: block;
      text-align: center;
      margin-top: 15px;
      color: #145A32;
      text-decoration: none;
      font-weight: 600;
    }
  </style>
</head>
<body>
  <header>Eco Point 🌿</header>
  <div class="container">
    <h2>Edit Your Profile</h2>
    <form action="../Backend/update_profile.php" method="POST">
      <label>Name</label>
      <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>

      <label>Email</label>
      <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

      <label>Phone</label>
      <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">

      <label>Location</label>
      <input type="text" name="location" value="<?php echo htmlspecialchars($user['location']); ?>">

      <label>Bio</label>
      <textarea name="bio" rows="4"><?php echo htmlspecialchars($user['bio']); ?></textarea>

      <button type="submit">Save Changes</button>
      <a href="profile.php" class="back-link">← Back to Profile</a>
    </form>
  </div>
</body>
</html>
