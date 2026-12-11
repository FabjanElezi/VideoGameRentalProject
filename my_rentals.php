<link rel="stylesheet" href="css/style.css">
<?php include 'includes/header.php'; ?>


<?php include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    // The page has already started printing HTML, so a redirect header would not work here.
    echo "<a href='login.php'>Please log in</a>";
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$stmt = $conn->prepare("SELECT games.game_name, rentals.rent_date
        FROM rentals
        JOIN games ON rentals.game_id = games.id
        WHERE rentals.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

echo "<h2>My Rentals</h2>";

while ($row = $result->fetch_assoc()) {
    echo htmlspecialchars($row['game_name'], ENT_QUOTES) . " - " . htmlspecialchars($row['rent_date'], ENT_QUOTES) . "<br>";
}

echo "<br><a href='games.php'>Back</a>";
?>
