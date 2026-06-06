<?php
include "../config/db.php";

// Protect page: must be logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$username = isset($_SESSION["user_name"]) ? $_SESSION["user_name"] : "User";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
.dashboard-hero {
    background: linear-gradient(135deg, #1f1f1f, #2c2c2c);
    color: white;
    padding: 60px 20px;
    border-radius: 12px;
}

.dashboard-card i {
    font-size: 2rem;
    color: #f05454;
}
</style>
</head>

<body class="bg-light">

<?php include "partials/navbar.php"; ?>

<div class="container my-5">

<!-- HERO -->
<div class="dashboard-hero text-center mb-5">
<h1 class="fw-bold">Welcome, <?php echo htmlspecialchars($username); ?> 👋</h1>
<p class="mt-2">
Manage your activity and explore artists
</p>
</div>

<!-- DASHBOARD ACTIONS -->
<div class="row g-4">

<div class="col-md-4">
<div class="card dashboard-card shadow-sm h-100 text-center p-4">
<i class="bi bi-palette mb-3"></i>
<h5>Browse Artists</h5>
<p class="text-muted small">
Discover featured artists and explore their artwork.
</p>
<a href="browse_artists.php" class="btn btn-outline-dark btn-sm">
Go
</a>
</div>
</div>

<div class="col-md-4">
<div class="card dashboard-card shadow-sm h-100 text-center p-4">
<i class="bi bi-cart-check mb-3"></i>
<h5>Checkout</h5>
<p class="text-muted small">
Support artists by purchasing artwork.
</p>
<a href="checkout.php" class="btn btn-outline-dark btn-sm">
Go
</a>
</div>
</div>

<div class="col-md-4">
<div class="card dashboard-card shadow-sm h-100 text-center p-4">
<i class="bi bi-box-arrow-right mb-3"></i>
<h5>Logout</h5>
<p class="text-muted small">
Securely end your session.
</p>
<a href="logout.php" class="btn btn-outline-dark btn-sm">
Logout
</a>
</div>
</div>

</div>

</div>

<?php include "partials/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
