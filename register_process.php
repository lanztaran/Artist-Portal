<?php
session_start();
include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.php");
    exit();
}

$username = trim($_POST['username']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$confirmPassword = $_POST['confirm_password'];

// Validation
if (empty($username) || empty($email) || empty($password)) {
    die("All fields are required.");
}

if ($password !== $confirmPassword) {
    die("Passwords do not match.");
}

// Check existing user
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
$stmt->bind_param("ss", $username, $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->fetch_assoc()) {
    die("Username or email already exists.");
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert user
$stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
$role = "customer";
$stmt->bind_param("ssss", $username, $email, $hashedPassword, $role);

if ($stmt->execute()) {
    header("Location: login.php");
    exit();
} else {
    die("Registration failed.");
}
?>