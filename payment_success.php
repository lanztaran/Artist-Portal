<?php
session_start();

include("config/db.php");
include("config/sendgrid.php");

require 'vendor/autoload.php';

use SendGrid\Mail\Mail;

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT * FROM users WHERE id=?"
);

$stmt->bind_param(
    "i",
    $user_id
);

$stmt->execute();

$result = $stmt->get_result();

$user = $result->fetch_assoc();

$username = $user['name'];
$email = $user['email'];


/* Prevent duplicate emails on refresh */

if(!isset($_SESSION['email_sent'])){

$_SESSION['email_sent']=true;


/* SEND EMAIL */

$message = new Mail();

$message->setFrom(
    SENDER_EMAIL,
    SENDER_NAME
);

$message->setSubject(
    "Payment Successful 🎉"
);

$message->addTo(
    $email,
    $username
);

$message->addContent(
    "text/html",

"
<h2>Congratulations ".$username." 🎉</h2>

<p>
Your payment has been successfully processed.
</p>

<p>
Thank you for using Artist Portal.
</p>
"
);

try{

$sendgrid=new \SendGrid(
SENDGRID_API_KEY
);

$response=$sendgrid->send(
$message
);

}catch(Exception $e){

error_log(
$e->getMessage()
);

}

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Payment Successful</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

.success-card{

max-width:950px;
margin:auto;
margin-top:30px;

}

</style>

</head>

<body class="bg-light">

<div class="container">

<div class="card shadow p-5 text-center success-card">

<div style="font-size:80px">

🎉

</div>

<h1 class="text-success">

Payment Successful!

</h1>

<br>

<h2>

Congratulations on your purchase,

<strong>

<?php echo htmlspecialchars($username); ?>

</strong>

</h2>

<br>

<p class="lead">

A confirmation email has been sent to:

<br>

<strong>

<?php echo htmlspecialchars($email); ?>

</strong>

</p>

<hr>

<div class="d-grid gap-3">

<a
href="customer_dashboard.php"
class="btn btn-success btn-lg">

Go to Dashboard

</a>

<a
href="browse_artists.php"
class="btn btn-outline-dark btn-lg">

Browse More Artists

</a>

</div>

</div>

</div>

</body>

</html>