<?php
include "../config/db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$sql = "INSERT INTO contacts (name, email, message)
        VALUES (?, ?, ?)";

$params = array($name, $email, $message);
$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt) {
    echo "Message sent successfully.<br>";
    echo "<a href='contact.php'>Go back</a>";
} else {
    die(print_r(sqlsrv_errors(), true));
}
?>
