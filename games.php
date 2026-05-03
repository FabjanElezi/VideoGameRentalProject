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

    $game_id = $row['id'];
    $user_id = $_SESSION['user_id'];

    $check = $conn->query("SELECT * FROM rentals 
                           WHERE user_id=$user_id AND game_id=$game_id");

    echo "<div class='game'>";

    // IMAGE (uses game_name to match image file)
    $imageName = str_replace(" ", "", $row['game_name']);
    echo "<img src='images/" . $imageName . ".jpg' class='game-img'>";

    echo "<div class='game-info'>";
    echo "<b>" . $row['game_name'] . "</b><br>";
    echo "Genre: " . $row['genre'] . "<br>";
    echo "Price: " . $row['rental_price'] . "<br><br>";

    if ($check->num_rows > 0) {
        echo "<span class='rented'>Rented</span>";
    } else {
        echo "<a class='rentbtn' href='rent.php?game_id=" . $row['id'] . "'>Rent</a>";
    }

    echo "</div>";
    echo "</div>";
}
?>
