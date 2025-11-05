<?php
session_start();
include '../Backend/db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];
$user_query = "SELECT name, eco_points FROM users WHERE id = '$user_id'";
$user_result = $conn->query($user_query);
$user = $user_result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Eco Point | Habits</title>
  <link rel="stylesheet" href="../Asset/css/style.css">
  <script>
    async function markHabitDone(habitName, button) {
      button.disabled = true;
      button.innerText = "Updating...";

      const response = await fetch("../Backend/update_points.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ habit: habitName })
      });

      const result = await response.json();

      if (result.status === "success") {
        alert(`${habitName} done! You earned ${result.points_added} points 🌱`);
        // update on page without reload
        const points = document.getElementById("ecoPoints");
        points.innerText = parseInt(points.innerText) + result.points_added;
        button.innerText = "Completed ✅";
        button.style.backgroundColor = "#4CAF50";
      } else {
        alert(result.message);
        button.disabled = false;
        button.innerText = "Mark as Done";
      }
    }
  </script>
</head>
<body>
  <header>
  <nav class="navbar">
    <h1 class="logo">Eco Point 🌿</h1>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="habits.php">Habits</a></li>
      <li><a href="leaderboard.php">Leaderboard</a></li>
      <li><a href="profile.php">Profile</a></li>
      <li><a href="about.html">About</a></li>
      <li><a href="../Backend/logout.php" style="color: #ffebee;">Logout</a></li>
    </ul>
  </nav>
</header>

  <section class="habits-section">
    <h2>Welcome, <?php echo htmlspecialchars($user['name']); ?> 🌱</h2>
    <p>Your Current Eco Points: <strong id="ecoPoints"><?php echo $user['eco_points']; ?></strong></p>

    <div class="habits-grid">
      <div class="habit-card">
        <h3>🌳 Plant a Tree</h3>
        <p>Earn 50 points for planting a tree today!</p>
        <button class="btn" onclick="markHabitDone('Plant a Tree', this)">Mark as Done</button>
      </div>
      <div class="habit-card">
        <h3>🚲 Use Public Transport</h3>
        <p>Earn 30 points for using public or eco transport.</p>
        <button class="btn" onclick="markHabitDone('Use Public Transport', this)">Mark as Done</button>
      </div>
      <div class="habit-card">
        <h3>💧 Save Water</h3>
        <p>Earn 20 points for saving water today.</p>
        <button class="btn" onclick="markHabitDone('Save Water', this)">Mark as Done</button>
      </div>
    </div>
  </section>

  <footer>
    <p>© 2025 Eco Point | Green Habit Tracker</p>
  </footer>
</body>
</html>
