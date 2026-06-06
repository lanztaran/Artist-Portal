<?php
session_start();
require_once("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id=$_SESSION['user_id'];
$role=$_SESSION['role'] ?? 'user';

if($role=="admin"){

$stmt=$conn->prepare("
SELECT
c.*,
u.name
FROM commissions c
JOIN users u
ON c.user_id=u.id
ORDER BY c.created_at DESC
");

$stmt->execute();

}else{

$stmt=$conn->prepare("
SELECT *
FROM commissions
WHERE user_id=?
ORDER BY created_at DESC
");

$stmt->bind_param(
"i",
$user_id
);

$stmt->execute();

}

$result=$stmt->get_result();

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>

Receipts History

</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body class="bg-light">

<?php include "partials/navbar.php"; ?>

<div class="container mt-5">

<h2 class="text-center mb-4">

Receipts History

</h2>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<?php if($role=="admin"): ?>

<th>User</th>

<?php endif; ?>

<th>Commission</th>

<th>Price</th>

<th>Status</th>

<th>Date</th>

<th>Receipt</th>

</tr>

</thead>

<tbody>

<?php while($row=$result->fetch_assoc()): ?>

<tr>

<?php if($role=="admin"): ?>

<td>

<?= htmlspecialchars($row['name']) ?>

</td>

<?php endif; ?>

<td>

<?= htmlspecialchars($row['commission_type']) ?>

</td>

<td>

$<?= number_format($row['price'],2) ?>

</td>

<td>

<?php

if($row['status']=="Completed"){

echo
"<span class='badge bg-success'>
Completed
</span>";

}else{

echo
"<span class='badge bg-warning'>
Pending
</span>";

}

?>

</td>

<td>

<?= htmlspecialchars($row['created_at']) ?>

</td>

<td>

<a
href="receipt.php?id=<?= $row['id'] ?>"
class="btn btn-primary btn-sm">

View

</a>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>


<div class="text-center mt-4">

<a
href="dashboard.php"
class="btn btn-primary me-2">

Dashboard

</a>

<a
href="browse_artists.php"
class="btn btn-success me-2">

Browse Artists

</a>

<a
href="index.php"
class="btn btn-dark">

Home

</a>

</div>

</div>

</body>

</html>