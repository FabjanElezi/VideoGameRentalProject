<?php include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$game_id = filter_input(INPUT_GET, 'game_id', FILTER_VALIDATE_INT);

if ($game_id) {
    $stmt = $conn->prepare("INSERT INTO rentals (user_id, game_id, rent_date) VALUES (?, ?, CURDATE())");
    $stmt->bind_param("ii", $user_id, $game_id);
    $stmt->execute();
}

header("Location: my_rentals.php");
exit();
?>
