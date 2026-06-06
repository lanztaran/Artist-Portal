<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (
    !isset($_POST['artist_id']) ||
    !isset($_POST['commission_type']) ||
    !isset($_POST['price']) ||
    !isset($_POST['notes'])
) {
    header("Location: index.php");
    exit();
}

$artist_id = intval($_POST['artist_id']);
$commission_type = $_POST['commission_type'];
$price = intval($_POST['price']);
$notes = $_POST['notes'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.error { color:#dc3545; font-size:0.9rem; }
</style>
</head>

<body class="bg-light">

<?php include "partials/navbar.php"; ?>

<div class="container py-5">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow p-4">

<h3>Payment</h3>
<p><strong>Commission:</strong> <?php echo htmlspecialchars($commission_type); ?></p>
<p><strong>Price:</strong> $<?php echo $price; ?></p>

<form id="paymentForm">

<input type="hidden" name="artist_id" value="<?php echo $artist_id; ?>">
<input type="hidden" name="commission_type" value="<?php echo htmlspecialchars($commission_type); ?>">
<input type="hidden" name="price" value="<?php echo $price; ?>">
<input type="hidden" name="description" value="<?php echo htmlspecialchars($notes); ?>">

<div class="mb-3">
<label>Full Name</label>
<input type="text" class="form-control" name="full_name" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" class="form-control" name="email" required>
</div>

<div class="mb-3">
<label>Card Number</label>
<input type="text" class="form-control" id="cardNumber">
<div class="error" id="cardError"></div>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label>Expiry (MM/YY)</label>
<input type="text" class="form-control" id="expiry">
<div class="error" id="expiryError"></div>
</div>

<div class="col-md-6 mb-3">
<label>CVV</label>
<input type="text" class="form-control" id="cvv">
<div class="error" id="cvvError"></div>
</div>
</div>

<button type="submit" class="btn btn-danger btn-lg w-100" id="payBtn" disabled>
Confirm Payment
</button>

</form>

</div>
</div>
</div>
</div>

<script>
const cardInput = document.getElementById("cardNumber");
const expiryInput = document.getElementById("expiry");
const cvvInput = document.getElementById("cvv");
const payBtn = document.getElementById("payBtn");

const cardError = document.getElementById("cardError");
const expiryError = document.getElementById("expiryError");
const cvvError = document.getElementById("cvvError");

function luhnCheck(num) {
    let sum = 0;
    let alt = false;
    for (let i = num.length - 1; i >= 0; i--) {
        let n = parseInt(num[i]);
        if (alt) {
            n *= 2;
            if (n > 9) n -= 9;
        }
        sum += n;
        alt = !alt;
    }
    return sum % 10 === 0;
}

function validateCard() {
    const value = cardInput.value.replace(/\D/g, '');
    if (value.length < 13 || value.length > 19 || !luhnCheck(value)) {
        cardError.textContent = "Invalid card number";
        return false;
    }
    cardError.textContent = "";
    return true;
}

function validateExpiry() {
    const value = expiryInput.value;

    if (!/^\d{2}\/\d{2}$/.test(value)) {
        expiryError.textContent = "Invalid format";
        return false;
    }

    const [month, year] = value.split("/").map(Number);

    if (month < 1 || month > 12) {
        expiryError.textContent = "Invalid month";
        return false;
    }

    expiryError.textContent = "";
    return true;
}

function validateCVV() {
    if (!/^\d{3,4}$/.test(cvvInput.value)) {
        cvvError.textContent = "Invalid CVV";
        return false;
    }
    cvvError.textContent = "";
    return true;
}

function validateForm() {
    payBtn.disabled = !(validateCard() && validateExpiry() && validateCVV());
}

cardInput.addEventListener("input", validateForm);
expiryInput.addEventListener("input", validateForm);
cvvInput.addEventListener("input", validateForm);

document.getElementById("paymentForm").addEventListener("submit", async function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    try {
        const res = await fetch("api/processpayment.php", {
            method: "POST",
            body: formData
        });

        const data = await res.json();

        if (data.status === "success") {
            window.location.href = "payment_success.php";
        } else {
            alert(data.message || "Payment failed");
        }

    } catch (err) {
        alert("Server error");
    }
});
</script>

</body>
</html>