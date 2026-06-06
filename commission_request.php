<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Commission Request</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <h3 class="mb-4">Commission Request Form</h3>

            <form action="commission_process.php" method="post">

                <div class="mb-3">
                    <label class="form-label">Commission Type</label>
                    <select name="commission_type" class="form-control" required>
                        <option value="">Select</option>
                        <option value="Portrait">Portrait</option>
                        <option value="Full Body">Full Body</option>
                        <option value="Character Design">Character Design</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Price (PHP)</label>
                    <input type="number" name="price" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">Submit Request</button>

            </form>

            <div class="mt-3">
                <a href="customer_dashboard.php">Back to Dashboard</a>
            </div>

        </div>
    </div>
</div>

</body>
</html>
