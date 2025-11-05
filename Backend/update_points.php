<?php
session_start();
include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
  echo json_encode(["status" => "error", "message" => "User not logged in"]);
  exit();
}

$user_id = $_SESSION['user_id'];

// Get habit data from frontend
$data = json_decode(file_get_contents("php://input"), true);
$habit = $data["habit"] ?? "";

// Habit points mapping
$points = [
  "Plant a Tree" => 50,
  "Use Public Transport" => 30,
  "Save Water" => 20
];

// Validate habit
if (!array_key_exists($habit, $points)) {
  echo json_encode(["status" => "error", "message" => "Invalid habit"]);
  exit();
}

$add_points = $points[$habit];

// ✅ Update eco_points for current user
$updatePoints = $conn->prepare("UPDATE users SET eco_points = eco_points + ? WHERE id = ?");
$updatePoints->bind_param("ii", $add_points, $user_id);
if (!$updatePoints->execute()) {
  echo json_encode(["status" => "error", "message" => "Failed to update points"]);
  exit();
}

// ✅ Recalculate rank for all users
$conn->query("SET @rank := 0;");
$conn->query("
  UPDATE users 
  JOIN (
      SELECT id, (@rank := @rank + 1) AS new_rank
      FROM users
      ORDER BY eco_points DESC
  ) ranked ON users.id = ranked.id
  SET users.rank = ranked.new_rank;
");

// ✅ Fetch updated user rank and points to send back
$userQuery = $conn->prepare("SELECT eco_points, rank FROM users WHERE id = ?");
$userQuery->bind_param("i", $user_id);
$userQuery->execute();
$result = $userQuery->get_result();
$user = $result->fetch_assoc();

// ✅ Return success response
echo json_encode([
  "status" => "success",
  "points_added" => $add_points,
  "new_points" => $user['eco_points'],
  "new_rank" => $user['rank']
]);
?>
