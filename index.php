<?php
include "config/db.php";

$sql = "SELECT * FROM artists ORDER BY RAND() LIMIT 6";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Artist Portal</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
.hero {
    background: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
                url("assets/hero.jpg");
    background-size: cover;
    background-position: center;
    min-height: 70vh;
    display: flex;
    align-items: center;
}

.artist-card img {
    height: 250px;
    object-fit: cover;
}
</style>
</head>

<body class="bg-light">

<?php include "partials/navbar.php"; ?>

<section class="hero text-white text-center">
<div class="container">
<h1 class="display-4 fw-bold">Discover Amazing Artists</h1>
<p class="lead mt-3">
Explore unique artworks and support digital artists.
</p>

<div class="mt-4">
<a href="browse_artists.php" class="btn btn-danger btn-lg me-2">Browse Artists</a>
<a href="register.php" class="btn btn-outline-light btn-lg">Join Now</a>
</div>
</div>
</section>

<section class="container my-5">
<div class="text-center mb-4">
<h2 class="fw-bold">Featured Artists</h2>
<p class="text-muted">Discover someone new every time</p>
</div>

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

<img src="<?php echo $image; ?>" class="card-img-top" alt="Artist Image">

<div class="card-body text-center">
<h5 class="card-title"><?php echo htmlspecialchars($artist['name']); ?></h5>

<p class="card-text small text-muted">
<?php echo htmlspecialchars($bio); ?>
</p>

<a href="artist_profile.php?id=<?php echo $artist['id']; ?>" class="btn btn-outline-dark btn-sm">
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
</section>

<?php include "partials/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>