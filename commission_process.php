<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (
    !isset($_POST['artist_id']) ||
    !isset($_POST['commission_type']) ||
    !isset($_POST['price']) ||
    !isset($_POST['notes'])
) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$artist_id = intval($_POST['artist_id']);
$commission_type = $_POST['commission_type'];
$description = $_POST['notes'];
$price = floatval($_POST['price']);

$stmt = $conn->prepare("
INSERT INTO commissions (user_id, artist_id, commission_type, description, price, status)
VALUES (?, ?, ?, ?, ?, 'pending')
");

$stmt->bind_param("iissd", $user_id, $artist_id, $commission_type, $description, $price);

if ($stmt->execute()) {

    $commission_id = $conn->insert_id;

    $payment_stmt = $conn->prepare("
    INSERT INTO payments (commission_id, amount, payment_method, status)
    VALUES (?, ?, 'card', 'paid')
    ");

    $payment_stmt->bind_param("id", $commission_id, $price);
    $payment_stmt->execute();

    header("Location: checkout_success.php?commission_id=" . $commission_id);
    exit();

} else {
    die("Error saving commission.");
}
?>