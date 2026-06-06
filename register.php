<?php
session_start();
include "config/db.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["username"]);
    $email = strtolower(trim($_POST["email"]));
    $password = $_POST["password"];
    $confirm = $_POST["confirm_password"];

    if ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hashed);

        if ($stmt->execute()) {
            $success = "Account created successfully. You may now log in.";
        } else {
            $error = "Email already exists or error occurred.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.register-container {
    min-height: 80vh;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
</head>

<body class="bg-light">

<?php include "partials/navbar.php"; ?>

<div class="register-container">
<div class="card shadow p-4" style="width:100%; max-width:450px;">

<h3 class="text-center mb-2">Create an Account</h3>
<p class="text-center text-muted mb-4">
Join the Artist Portal community
</p>

<?php if ($error): ?>
<div class="alert alert-danger text-center">
<?php echo $error; ?>
</div>
<?php endif; ?>

<?php if ($success): ?>
<div class="alert alert-success text-center">
<?php echo $success; ?>
</div>
<?php endif; ?>

<form method="POST">

<div class="mb-3">
<label class="form-label">Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="mb-4">
<label class="form-label">Confirm Password</label>
<input type="password" name="confirm_password" class="form-control" required>
</div>

<button type="submit" class="btn btn-danger w-100">
Register
</button>
</form>

<p class="text-center mt-3">
Already have an account?
<a href="login.php">Login here</a>
</p>

</div>
</div>

<?php include "partials/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>