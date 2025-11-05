<?php
session_start();
include '../Backend/db_connect.php';

// Fetch leaderboard data sorted by eco_points
$query = "SELECT id, name, eco_points FROM users ORDER BY eco_points DESC";
$result = $conn->query($query);

if (!$result) {
  die("Database query failed: " . $conn->error);
}

$loggedInUserId = $_SESSION['user_id'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Eco Point | Leaderboard</title>
  <link rel="stylesheet" href="../Asset/css/style.css">
  <style>
    .leaderboard-section {
      text-align: center;
      padding: 40px;
      background: #f6fff6;
      min-height: 80vh;
    }
    .leaderboard-table {
      width: 80%;
      margin: 20px auto;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .leaderboard-table th, .leaderboard-table td {
      border: 1px solid #ddd;
      padding: 12px;
      text-align: center;
    }
    .leaderboard-table th {
      background-color: #4CAF50;
      color: white;
    }
    .highlight-user {
      background-color: #c2f0c2;
      font-weight: bold;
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
        <li><a href="leaderboard.php" class="active">Leaderboard</a></li>
        <li><a href="profile.php">Profile</a></li>
        <li><a href="about.php">About</a></li>
      </ul>
    </nav>
  </header>

  <section class="leaderboard-section">
    <h2>🌍 Global Leaderboard</h2>
    <table class="leaderboard-table">
      <thead>
        <tr>
          <th>Rank</th>
          <th>User</th>
          <th>Eco Points</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $rank = 1;
        while ($row = $result->fetch_assoc()) {
          $highlight = ($loggedInUserId == $row['id']) ? "class='highlight-user'" : "";
          $medal = "";
          if ($rank == 1) $medal = "🥇";
          elseif ($rank == 2) $medal = "🥈";
          elseif ($rank == 3) $medal = "🥉";

          echo "<tr $highlight>
                  <td>{$rank} {$medal}</td>
                  <td>" . htmlspecialchars($row['name']) . "</td>
                  <td>{$row['eco_points']}</td>
                </tr>";
          $rank++;
        }
        ?>
      </tbody>
    </table>
  </section>

  <footer>
    <p>© 2025 Eco Point | Green Habit Tracker</p>
  </footer>
</body>
</html>
