<?php
session_start();

require_once("config/db.php");

if(!isset($_SESSION['user_id'])){

die("Access denied");

}

$user_id=$_SESSION['user_id'];

$role=$_SESSION['role'] ?? 'user';

$image=$_GET['image'] ?? '';

$artist_id=intval(
$_GET['artist_id'] ?? 0
);

if(empty($image)){

die("Image missing");

}

/* Admin can delete anything */

if($role=="admin"){

$stmt=$conn->prepare(
"
DELETE
FROM artworks
WHERE image_url=?
"
);

$stmt->bind_param(
"s",
$image
);

}

/* Artist only own images */

elseif(
$role=="artist"
&&
$user_id==$artist_id
){

$stmt=$conn->prepare(
"
DELETE
FROM artworks
WHERE image_url=?
AND artist_id=?
"
);

$stmt->bind_param(
"si",
$image,
$artist_id
);

}

else{

die("Access denied");

}

$stmt->execute();

header(
"Location: artist_profile.php?id=".$artist_id
);

exit();
?>