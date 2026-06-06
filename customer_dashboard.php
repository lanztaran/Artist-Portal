<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Customer Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include "partials/navbar.php"; ?>

<div class="container mt-5">
  <h2 class="mb-4">Welcome, <?php echo $_SESSION['username']; ?></h2>

  <div class="row g-4">
    <div class="col-md-6">
      <div class="card shadow p-4">
        <h5>Request a Commission</h5>
        <p>Create a new art commission request.</p>
        <a href="commission_request.php" class="btn btn-primary">Request</a>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card shadow p-4">
        <h5>Logout</h5>
        <p>End your session securely.</p>
        <a href="logout.php" class="btn btn-danger">Logout</a>
      </div>
    </div>
  </div>
</div>

</body>
</html>
