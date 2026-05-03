<link rel="stylesheet" href="css/style.css">
<?php include 'includes/header.php'; ?>


<?php include 'includes/db.php';

$user_id = $_SESSION['user_id'];

$sql = "SELECT games.game_name, rentals.rent_date
        FROM rentals
        JOIN games ON rentals.game_id = games.id
        WHERE rentals.user_id = $user_id";

$result = $conn->query($sql);

echo "<h2>My Rentals</h2>";

while ($row = $result->fetch_assoc()) {
    echo $row['game_name'] . " - " . $row['rent_date'] . "<br>";
}

echo "<br><a href='games.php'>Back</a>";
?>
