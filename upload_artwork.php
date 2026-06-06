<?php
session_start();

include "config/db.php";
include "config/cloudinary.php";

use Cloudinary\Api\Upload\UploadApi;


/* Permission check */

if(
!isset($_SESSION['role'])
||
(
$_SESSION['role']!="admin"
&&
$_SESSION['role']!="artist"
)
){

die("Access denied");

}


if($_SERVER["REQUEST_METHOD"]!="POST"){

die("Invalid request");

}

$artist_id=$_POST['artist_id'];

if(!isset($_FILES['artwork'])){

die("No image uploaded");

}

try{

$result=(new UploadApi())->upload(

$_FILES['artwork']['tmp_name'],

[
'folder'=>'artist_portal/artist'.$artist_id
]

);

$imageURL=$result['secure_url'];


/* Save Cloudinary URL */

$stmt=$conn->prepare(

"INSERT INTO artworks
(artist_id,image_url)
VALUES(?,?)"

);

$stmt->bind_param(

"is",

$artist_id,
$imageURL

);

$stmt->execute();

header(

"Location: artist_profile.php?id=".$artist_id

);

exit();

}
catch(Exception $e){

die(

$e->getMessage()

);

}

?>