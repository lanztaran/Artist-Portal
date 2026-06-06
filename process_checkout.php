<?php
session_start();
require_once("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$artist_id = intval($_POST['artist_id']);
$artist_name = $_POST['artist_name'];
$commission_type = $_POST['commission_type'];
$price = intval($_POST['price']);
$notes = trim($_POST['notes']);

if ($notes === '') {
    $notes = 'No additional notes.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Confirm Checkout</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<?php include "partials/navbar.php"; ?>

<div class="container py-5">
<div class="row justify-content-center">
<div class="col-md-7">

<div class="card shadow p-4">

<h3>Confirm Your Order</h3>

<hr>

<p><strong>Artist:</strong> <?php echo htmlspecialchars($artist_name); ?></p>
<p><strong>Commission:</strong> <?php echo htmlspecialchars($commission_type); ?></p>
<p><strong>Description:</strong><br><?php echo nl2br(htmlspecialchars($notes)); ?></p>

<h4 class="text-danger">$<?php echo $price; ?></h4>

<form method="POST" action="checkout.php">

<input type="hidden" name="artist_id" value="<?php echo $artist_id; ?>">
<input type="hidden" name="artist_name" value="<?php echo htmlspecialchars($artist_name); ?>">
<input type="hidden" name="commission_type" value="<?php echo htmlspecialchars($commission_type); ?>">
<input type="hidden" name="price" value="<?php echo $price; ?>">
<input type="hidden" name="notes" value="<?php echo htmlspecialchars($notes); ?>">

<button class="btn btn-danger w-100 mt-3">
Proceed to Payment
</button>

</form>

</div>
</div>
</div>
</div>

</body>
</html>