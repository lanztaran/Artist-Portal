<?php
include "config/db.php";

$sql = "SELECT * FROM artists";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Browse Artists</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.artist-card img {
    height: 250px;
    object-fit: cover;
}
</style>
</head>

<body class="bg-light">

<?php include "partials/navbar.php"; ?>

<div class="container my-5">

<h2 class="text-center mb-4">Browse Artists</h2>

<div class="row g-4">

<?php
if ($result && $result->num_rows > 0) {
    while ($artist = $result->fetch_assoc()) {

        $image = "assets/" . $artist['profile_image'];

        $bio = !empty($artist['bio']) 
            ? substr($artist['bio'], 0, 80) . "..." 
            : "No description available.";
?>

<div class="col-md-4">
<div class="card artist-card shadow-sm h-100">

<img src="<?php echo $image; ?>" class="card-img-top">

<div class="card-body text-center">

<h5 class="card-title">
<?php echo htmlspecialchars($artist['name']); ?>
</h5>

<p class="card-text small text-muted">
<?php echo htmlspecialchars($bio); ?>
</p>

<a href="artist_profile.php?id=<?php echo $artist['id']; ?>" 
class="btn btn-outline-dark btn-sm">
View Profile
</a>

</div>
</div>
</div>

<?php
    }
} else {
    echo "<p class='text-center'>No artists found</p>";
}
?>

</div>
</div>

<?php include "partials/footer.php"; ?>

</body>
</html>