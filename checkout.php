<?php
session_start();

if (!isset($_SESSION['user_id'])) {
header("Location:login.php");
exit();
}

$artist_name=$_POST['artist_name'];
$commission_type=$_POST['commission_type'];
$notes=$_POST['notes'];
$price=$_POST['price'];

include("config/paypal.php");
?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Checkout</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<?php include "partials/navbar.php"; ?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-md-7">

<div class="card shadow p-4">

<h2>Checkout</h2>

<hr>

<p><strong>Artist:</strong> <?php echo $artist_name;?></p>

<p><strong>Commission:</strong> <?php echo $commission_type;?></p>

<p><strong>Description:</strong><br><?php echo $notes;?></p>

<h3 class="text-danger">

$<?php echo $price; ?>

</h3>

<hr>

<div id="paypal-button-container"></div>

</div>

</div>

</div>

</div>

<script src="https://www.paypal.com/sdk/js?client-id=<?php echo PAYPAL_CLIENT_ID; ?>&currency=USD"></script>

<script>

paypal.Buttons({

createOrder:function(data,actions){

return actions.order.create({

purchase_units:[{

amount:{

value:'<?php echo $price;?>'

}

}]

});

},

onApprove:function(data,actions){

return actions.order.capture()

.then(function(details){

window.location="payment_success.php";

});

}

}).render('#paypal-button-container');

</script>

</body>
</html>