<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$commission_id = isset($_GET['commission_id']) ? $_GET['commission_id'] : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout Success</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<?php include "partials/navbar.php"; ?>

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow text-center p-4">

<h2 class="text-success mb-3">Payment Successful</h2>

<p>Your commission has been submitted successfully.</p>

<?php if ($commission_id): ?>
<p class="text-muted">Commission ID: #<?= htmlspecialchars($commission_id); ?></p>
<?php endif; ?>

<div class="mt-4">

<a href="dashboard.php" class="btn btn-primary me-2">
Go to Dashboard
</a>

<a href="browse_artists.php" class="btn btn-outline-secondary">
Browse More Artists
</a>

</div>

</div>

</div>
</div>
</div>

</body>
</html>