<?php include 'includes/db.php';

$user_id = $_SESSION['user_id'];
$game_id = $_GET['game_id'];

$conn->query("INSERT INTO rentals (user_id, game_id, rent_date)
VALUES ($user_id, $game_id, CURDATE())");

header("Location: my_rentals.php");
exit();
?>
