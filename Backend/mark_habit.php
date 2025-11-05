<?php
header("Content-Type: application/json");
session_start();
include("db_connect.php");

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "User not logged in"]);
    exit;
}

$user_id = $_SESSION['user_id'];

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);
$habitName = $data['habit'] ?? '';

if (!$habitName) {
    echo json_encode(["status" => "error", "message" => "Habit name missing"]);
    exit;
}

// Define habit-to-points mapping
$habitPoints = [
    "Plant a Tree" => 50,
    "Use Public Transport" => 30,
    "Save Water" => 20
];

if (!isset($habitPoints[$habitName])) {
    echo json_encode(["status" => "error", "message" => "Invalid habit"]);
    exit;
}

$points = $habitPoints[$habitName];
$today = date("Y-m-d");

// Prevent multiple marks per day
$check = $conn->prepare("SELECT id FROM user_habits WHERE user_id=? AND habit_name=? AND date_done=?");
$check->bind_param("iss", $user_id, $habitName, $today);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Already marked today"]);
    exit;
}

// Begin transaction
$conn->begin_transaction();

try {
    // Insert habit completion
    $insert = $conn->prepare("INSERT INTO user_habits (user_id, habit_name, date_done, points_awarded) VALUES (?, ?, ?, ?)");
    $insert->bind_param("issi", $user_id, $habitName, $today, $points);
    $insert->execute();

    // Update user points
    $update = $conn->prepare("UPDATE users SET eco_points = eco_points + ? WHERE id=?");
    $update->bind_param("ii", $points, $user_id);
    $update->execute();

    // Fetch updated points
    $p = $conn->prepare("SELECT eco_points FROM users WHERE id=?");
    $p->bind_param("i", $user_id);
    $p->execute();
    $pointsResult = $p->get_result()->fetch_assoc();
    $totalPoints = $pointsResult['eco_points'];

    // Determine rank based on points
    if ($totalPoints >= 500) {
        $rank = "Eco Legend 🌿";
    } elseif ($totalPoints >= 250) {
        $rank = "Green Hero 🍃";
    } elseif ($totalPoints >= 100) {
        $rank = "Eco Warrior 🌱";
    } else {
        $rank = "Newbie 🌼";
    }

    // Update rank
    $r = $conn->prepare("UPDATE users SET rank=? WHERE id=?");
    $r->bind_param("si", $rank, $user_id);
    $r->execute();

    $conn->commit();

    echo json_encode([
        "status" => "success",
        "points_added" => $points,
        "new_rank" => $rank,
        "total_points" => $totalPoints
    ]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(["status" => "error", "message" => "Database error"]);
}
?>
