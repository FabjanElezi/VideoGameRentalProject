<?php
$conn = new mysqli("localhost", "root", "", "videogame_rental");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();
?>
