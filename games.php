<?php include 'includes/db.php'; ?>

<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="css/style.css">

<?php
$result = $conn->query("SELECT * FROM games");

while ($row = $result->fetch_assoc()) {

    $game_id = (int)$row['id'];
    $user_id = (int)$_SESSION['user_id'];

    $check = $conn->prepare("SELECT 1 FROM rentals WHERE user_id = ? AND game_id = ?");
    $check->bind_param("ii", $user_id, $game_id);
    $check->execute();
    $check = $check->get_result();

    echo "<div class='game'>";

    // IMAGE (uses game_name to match image file)
    $imageName = str_replace(" ", "", $row['game_name']);
    echo "<img src='images/" . htmlspecialchars(rawurlencode($imageName), ENT_QUOTES) . ".jpg' class='game-img'>";

    echo "<div class='game-info'>";
    echo "<b>" . htmlspecialchars($row['game_name'], ENT_QUOTES) . "</b><br>";
    echo "Genre: " . htmlspecialchars($row['genre'], ENT_QUOTES) . "<br>";
    echo "Price: " . htmlspecialchars($row['rental_price'], ENT_QUOTES) . "<br><br>";

    if ($check->num_rows > 0) {
        echo "<span class='rented'>Rented</span>";
    } else {
        echo "<a class='rentbtn' href='rent.php?game_id=" . $game_id . "'>Rent</a>";
    }

    echo "</div>";
    echo "</div>";
}
?>
