<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$sql = "
SELECT c.id, u.name, c.commission_type, c.description, c.price, c.status, c.created_at
FROM commissions c
JOIN users u ON c.user_id = u.id
ORDER BY c.created_at DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Commissions</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include "partials/navbar.php"; ?>

<div class="container mt-5">
<h2>Commission Requests</h2>

<table class="table table-bordered table-striped mt-3">
<tr>
<th>ID</th>
<th>User</th>
<th>Type</th>
<th>Description</th>
<th>Price</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php
if ($result && $result->num_rows > 0):
    while ($row = $result->fetch_assoc()):
?>

<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['commission_type']) ?></td>
<td><?= htmlspecialchars($row['description']) ?></td>
<td>$<?= $row['price'] ?></td>
<td><?= $row['status'] ?></td>
<td><?= date('Y-m-d', strtotime($row['created_at'])) ?></td>
</tr>

<?php
    endwhile;
else:
?>

<tr>
<td colspan="7" class="text-center">No commissions found</td>
</tr>

<?php endif; ?>

</table>
</div>

</body>
</html>