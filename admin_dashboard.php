<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<?php include "partials/navbar.php"; ?>

<div class="container mt-5">

<h2 class="mb-4">Admin Dashboard</h2>

<div class="row g-4">

<div class="col-md-4">
<div class="card shadow p-4 text-center">
<h5 class="mb-3">View Commissions</h5>
<a href="admin_commissions.php" class="btn btn-primary w-100">Go</a>
</div>
</div>

<div class="col-md-4">
<div class="card shadow p-4 text-center">
<h5 class="mb-3">View Payments</h5>
<a href="admin_payments.php" class="btn btn-success w-100">Go</a>
</div>
</div>

<div class="col-md-4">
<div class="card shadow p-4 text-center">
<h5 class="mb-3">View Users</h5>
<a href="admin_users.php" class="btn btn-dark w-100">Go</a>
</div>
</div>

</div>

</div>

</body>
</html>