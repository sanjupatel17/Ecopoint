<?php
session_start();
include '../Backend/db_connect.php'; // Ensure this path is correct

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.html");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Eco Point | Green Habit Tracker</title>
  <link rel="stylesheet" href="../Asset/css/style.css">
  <style>
    /* Responsive Navbar & Layout Enhancements */
    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      background-color: #f5fff5;
    }

    header {
      background-color: #2e7d32;
      padding: 15px 20px;
      color: white;
    }

    .navbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
    }

    .logo {
      font-size: 1.8rem;
      font-weight: 600;
    }

    .nav-links {
      list-style: none;
      display: flex;
      gap: 20px;
      margin: 0;
      padding: 0;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    .nav-links a:hover,
    .nav-links .active {
      text-decoration: underline;
      color: #c8e6c9;
    }

    .hero {
      background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.4)), url('../Asset/img/green-bg.jpg') no-repeat center center/cover;
      color: white;
      text-align: center;
      padding: 120px 20px;
      border-radius: 0 0 25px 25px;
    }

    .hero-content {
      max-width: 700px;
      margin: 0 auto;
      animation: fadeIn 1s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-15px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .hero h2 {
      font-size: 2.5rem;
      margin-bottom: 20px;
    }

    .hero p {
      font-size: 1.2rem;
      margin-bottom: 30px;
    }

    .btn {
      background: #66bb6a;
      color: white;
      padding: 12px 25px;
      text-decoration: none;
      border-radius: 8px;
      font-size: 1rem;
      transition: background 0.3s ease;
    }

    .btn:hover {
      background: #43a047;
    }

    footer {
      background: #f1f1f1;
      text-align: center;
      padding: 15px 10px;
      color: #555;
      font-size: 0.9rem;
      position: relative;
      bottom: 0;
      width: 100%;
      margin-top: 40px;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .nav-links {
        flex-direction: column;
        gap: 10px;
        text-align: center;
        margin-top: 10px;
      }

      .hero h2 {
        font-size: 2rem;
      }

      .hero p {
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>
  <header>
    <nav class="navbar">
      <h1 class="logo">Eco Point 🌿</h1>
      <ul class="nav-links">
        <li><a href="index.php" class="active">Home</a></li>
        <li><a href="habits.php">Habits</a></li>
        <li><a href="leaderboard.php">Leaderboard</a></li>
        <li><a href="profile.php">Profile</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="../Backend/logout.php" style="color: #ffebee;">Logout</a></li>
      </ul>
    </nav>
  </header>

  <section class="hero">
    <div class="hero-content">
      <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?> 🌎</h2>
      <p>Join Eco Point and make small steps towards a sustainable planet.  
         Earn points for every eco-friendly action!</p>
      <a href="habits.php" class="btn">Start Tracking</a>
    </div>
  </section>

  <footer>
    <p>© 2025 Eco Point | Green Habit Tracker</p>
  </footer>
</body>
</html>
