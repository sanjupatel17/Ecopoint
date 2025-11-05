<?php
session_start();
include '../Backend/db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user info from database
$query = "SELECT name, email, eco_points, rank FROM users WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Default values if not found
$name = $user['name'] ?? 'Eco User';
$email = $user['email'] ?? 'example@ecopoint.com';
$points = $user['eco_points'] ?? 0;
$rank = $user['rank'] ?? '-';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Eco Point | Profile</title>
  <link rel="stylesheet" href="../Asset/css/style.css">
  <style>
    .profile-section {
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 60px 20px;
      background: #f0f8f5;
      min-height: 80vh;
    }

    .profile-card {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
      text-align: center;
      padding: 40px;
      width: 380px;
      transition: transform 0.3s ease;
      animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .profile-card:hover {
      transform: translateY(-5px);
    }

    .profile-img {
      width: 110px;
      height: 110px;
      border-radius: 50%;
      margin-bottom: 15px;
      border: 4px solid #57b894;
    }

    .profile-card h2 {
      margin: 10px 0;
      color: #2e8b57;
    }

    .profile-card p {
      color: #555;
      margin: 6px 0;
    }

    .progress-list {
      list-style: none;
      padding: 0;
      text-align: left;
      margin-top: 10px;
    }

    .progress-list li {
      background: #e6f7ee;
      border-left: 4px solid #2e8b57;
      padding: 10px;
      margin: 8px 0;
      border-radius: 8px;
      font-size: 0.95em;
    }

    .btn {
      display: inline-block;
      background: #2e8b57;
      color: #fff;
      padding: 10px 18px;
      border-radius: 8px;
      text-decoration: none;
      margin-top: 15px;
      transition: background 0.3s ease;
    }

    .btn:hover {
      background: #256f46;
    }

    footer {
      background: #2e8b57;
      color: #fff;
      text-align: center;
      padding: 12px 0;
      font-size: 0.9em;
    }
  </style>
</head>

<body>
  <header>
    <nav class="navbar">
      <h1 class="logo">Eco Point 🌿</h1>
      <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="habits.php">Habits</a></li>
        <li><a href="leaderboard.php">Leaderboard</a></li>
        <li><a href="profile.php" class="active">Profile</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="../Backend/logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

  <section class="profile-section">
    <div class="profile-card">
      <img src="../Asset/images/profile.png" alt="User Profile" class="profile-img">
      <h2><?php echo htmlspecialchars($name); ?></h2>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
      <p><strong>Eco Points:</strong> <?php echo htmlspecialchars($points); ?></p>
      <p><strong>Rank:</strong> #<?php echo htmlspecialchars($rank); ?></p>
      <hr>
      <h3>Habit Progress</h3>
      <ul class="progress-list">
        <li>🌳 Tree Planting – 70%</li>
        <li>🚲 Eco Transport – 50%</li>
        <li>💧 Water Saving – 90%</li>
      </ul>
      <a href="edit_profile.php" class="btn">✏️ Edit Profile</a>

    </div>
  </section>

  <footer>
    <p>© 2025 Eco Point | Green Habit Tracker</p>
  </footer>
</body>
</html>
