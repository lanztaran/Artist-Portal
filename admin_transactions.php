<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$sql = "
SELECT
    c.id,
    u.name AS customer,
    c.artist_id,
    c.commission_type,
    c.price,
    c.description,
    c.status,
    c.created_at
FROM commissions c
JOIN users u ON c.user_id = u.id
ORDER BY c.created_at DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Transactions</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<?php include "partials/navbar.php"; ?>

<div class="container py-5">

<h2 class="mb-4">All Transactions (Admin)</h2>

<div class="card shadow-sm">
<div class="table-responsive">

<table class="table table-striped mb-0">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Customer</th>
<th>Artist ID</th>
<th>Commission</th>
<th>Price</th>
<th>Notes</th>
<th>Status</th>
<th>Date</th>
</tr>
</thead>

<tbody>

<?php if ($result && $result->num_rows > 0): ?>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
<td>#<?= $row['id']; ?></td>
<td><?= htmlspecialchars($row['customer']); ?></td>
<td><?= htmlspecialchars($row['artist_id']); ?></td>
<td><?= htmlspecialchars($row['commission_type']); ?></td>
<td>₱<?= number_format($row['price'], 2); ?></td>
<td><?= nl2br(htmlspecialchars($row['description'])); ?></td>
<td><?= htmlspecialchars($row['status']); ?></td>
<td><?= $row['created_at']; ?></td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
<td colspan="8" class="text-center">No commissions found</td>
</tr>
<?php endif; ?>

</tbody>

</table>

</div>
</div>

</div>

</body>
</html>