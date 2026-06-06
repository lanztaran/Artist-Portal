<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$commission_id = intval($_POST['commission_id']);
$card_number = $_POST['card_number'];

// Get last 4 digits
$card_last4 = substr($card_number, -4);

// Get commission price
$stmt = $conn->prepare("SELECT price FROM commissions WHERE id = ?");
$stmt->bind_param("i", $commission_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    die("Commission not found.");
}

$amount = $row['price'];

// Insert payment
$stmt = $conn->prepare("INSERT INTO payments (commission_id, amount, card_last4, status) VALUES (?, ?, ?, ?)");
$status = "SUCCESS (SIMULATED)";
$stmt->bind_param("iiss", $commission_id, $amount, $card_last4, $status);

$success = $stmt->execute();

// Update commission status
$stmt = $conn->prepare("UPDATE commissions SET status = 'Paid' WHERE id = ?");
$stmt->bind_param("i", $commission_id);
$stmt->execute();

if ($success) {
    header("Location: payment_success.php");
    exit();
} else {
    die("Payment failed.");
}
?>