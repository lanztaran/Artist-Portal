<?php
session_start();
include "config/db.php";

if (isset($_SESSION["user_id"])) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Welcome</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<?php include "partials/navbar.php"; ?>

<div class="container d-flex justify-content-center align-items-center" style="min-height:80vh;">
<div class="card shadow p-4 text-center" style="max-width:400px;width:100%;">

<h3 class="mb-3">Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!</h3>

<a href="index.php" class="btn btn-danger w-100">
Go to Home
</a>

</div>
</div>

</body>
</html>
<?php
exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = strtolower(trim($_POST["email"]));
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["role"] = $user["role"];

            header("Location: login.php");
            exit();

        } else {
            $error = "Invalid password.";
        }

    } else {
        $error = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<?php include "partials/navbar.php"; ?>

<div class="container d-flex justify-content-center align-items-center" style="min-height:80vh;">
<div class="card shadow p-4" style="max-width:400px;width:100%;">

<h3 class="text-center mb-3">Welcome Back</h3>

<?php if ($error): ?>
<div class="alert alert-danger text-center">
<?php echo $error; ?>
</div>
<?php endif; ?>

<form method="POST">
<div class="mb-3">
<label>Email</label>
<input name="email" type="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input name="password" type="password" class="form-control" required>
</div>

<button class="btn btn-danger w-100">Login</button>
</form>

</div>
</div>

</body>
</html>