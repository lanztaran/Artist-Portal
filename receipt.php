<?php
session_start();

require_once("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: receipts.php");
    exit();
}

$receipt_id=intval(
$_GET['id']
);

$user_id=intval(
$_SESSION['user_id']
);

$role=
$_SESSION['role']
?? 'user';


if($role=="admin"){

$stmt=$conn->prepare(
"
SELECT *
FROM commissions
WHERE id=?
"
);

$stmt->bind_param(
"i",
$receipt_id
);

}else{

$stmt=$conn->prepare(
"
SELECT *
FROM commissions
WHERE id=?
AND user_id=?
"
);

$stmt->bind_param(
"ii",
$receipt_id,
$user_id
);

}

$stmt->execute();

$result=
$stmt->get_result();

$receipt=
$result->fetch_assoc();

if(!$receipt){

header(
"Location: receipts.php"
);

exit();

}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>

Receipt

</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body class="bg-light">

<?php include "partials/navbar.php"; ?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow p-4">

<h3 class="mb-3">

Receipt

</h3>

<hr>

<p>

<strong>

Commission:

</strong>

<?= htmlspecialchars(
$receipt['commission_type']
) ?>

</p>

<p>

<strong>

Price:

</strong>

$<?= number_format(
$receipt['price'],
2
) ?>

</p>

<p>

<strong>

Status:

</strong>

<?= htmlspecialchars(
$receipt['status']
) ?>

</p>

<p>

<strong>

Date:

</strong>

<?= htmlspecialchars(
$receipt['created_at']
) ?>

</p>

<?php
if(
!empty(
$receipt['description']
)
):
?>

<hr>

<p>

<strong>

Notes:

</strong>

</p>

<p>

<?= nl2br(
htmlspecialchars(
$receipt['description']
)
) ?>

</p>

<?php endif; ?>

<hr>

<div class="d-grid gap-2">

<a
href="receipts.php"
class="btn btn-dark">

Back to Receipts

</a>

<a
href="dashboard.php"
class="btn btn-primary">

Dashboard

</a>

<a
href="browse_artists.php"
class="btn btn-success">

Browse Artists

</a>

<a
href="index.php"
class="btn btn-secondary">

Home

</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>