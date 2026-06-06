<?php
include "../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment Successful</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<?php include "partials/navbar.php"; ?>

<div class="container d-flex justify-content-center align-items-center" style="min-height:80vh;">
<div class="card shadow p-5 text-center">

<h2 class="text-success mb-3">Payment Successful ✅</h2>

<p class="mb-3">
Thank you for supporting the artist!
</p>

<p class="text-muted">
This was a simulated transaction for academic purposes.
</p>

<a href="dashboard.php" class="btn btn-outline-dark mt-3">
Back to Dashboard
</a>

</div>
</div>

</body>
</html>
