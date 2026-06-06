<?php
session_start();
require_once("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$artist_id = $_POST['artist_id'];
$commission_type = $_POST['commission_type'];
$price = $_POST['price'];
$notes = $_POST['description'];

$stmt = $conn->prepare("INSERT INTO commissions (user_id, artist_id, commission_type, description, price, status) VALUES (?, ?, ?, ?, ?, 'Pending')");
$stmt->bind_param("iissd", $user_id, $artist_id, $commission_type, $notes, $price);

if ($stmt->execute()) {

    $_SESSION['last_commission'] = [
    'commission_type' => $commission_type,
    'price' => $price,
    'description' => $notes
    ];

    header("Location: payment_success.php");
    exit();

} else {
    echo "Error: " . $conn->error;
}
?>