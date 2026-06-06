<?php
session_start();

include "config/db.php";

if (!isset($_GET['id'])) {
    header("Location: browse_artists.php");
    exit();
}

$artist_id=$_GET['id'];

$stmt=$conn->prepare(
"SELECT * FROM artists WHERE id=?"
);

$stmt->bind_param(
"i",
$artist_id
);

$stmt->execute();

$result=$stmt->get_result();

$artist=$result->fetch_assoc();

if(!$artist){

die("Artist not found");

}

$artworks=[];


/* Local images */

$folder="assets/artists/artist".$artist_id;

if(is_dir($folder)){

$files=scandir($folder);

foreach($files as $file){

if(
$file!="."
&&
$file!=".."
&&
preg_match("/\.(jpg|jpeg|png|webp)$/i",$file)
){

if(strpos($file,"artwork")!==false){

$artworks[]=
$folder."/".$file;

}

}

}

}


/* Cloudinary images */

$stmt2=$conn->prepare(
"SELECT image_url
FROM artworks
WHERE artist_id=?"
);

$stmt2->bind_param(
"i",
$artist_id
);

$stmt2->execute();

$result2=
$stmt2->get_result();

while(
$row=
$result2->fetch_assoc()
){

$artworks[]=
$row['image_url'];

}


/* Upload permissions */

$canUpload=false;

if(isset($_SESSION['role'])){

if(
$_SESSION['role']=="admin"
||
$_SESSION['role']=="artist"
){

$canUpload=true;

}

}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>

<?php echo htmlspecialchars($artist['name']);?>

</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"
rel="stylesheet">

<style>

.artwork-thumb{

cursor:pointer;
transition:.3s;

}

.artwork-thumb:hover{

transform:scale(1.05);

}

.modal-nav{

position:absolute;
top:50%;
transform:translateY(-50%);
width:50px;
height:50px;
border-radius:50%;
background:rgba(0,0,0,.5);
color:white;
font-size:2rem;
display:flex;
justify-content:center;
align-items:center;
cursor:pointer;
z-index:100;

}

.modal-prev{

left:-70px;

}

.modal-next{

right:-70px;

}

</style>

</head>

<body class="bg-light">

<?php include "partials/navbar.php"; ?>

<div
style="
background-image:url('<?php echo !empty($artist['header_image']) ? "assets/".$artist['header_image'] : ''; ?>');
height:320px;
background-size:cover;
background-position:center;
">
</div>

<div class="container mt-n5">

<div class="row justify-content-center">

<div class="col-md-9">

<div class="card shadow p-4 text-center">

<img
src="<?php echo !empty($artist['profile_image']) ? "assets/".$artist['profile_image'] : ''; ?>"
class="rounded-circle mx-auto"
style="
width:150px;
height:150px;
object-fit:cover;
margin-top:-100px;
">

<h2 class="mt-3">

<?php echo htmlspecialchars($artist['name']);?>

</h2>

<p class="text-muted">

<?php echo htmlspecialchars($artist['bio']);?>

</p>

<hr>

<h4>

Artwork Gallery

</h4>

<?php if($canUpload){ ?>

<div class="card p-3 mb-4 text-start">

<h5>

Upload New Artwork

</h5>

<form
action="upload_artwork.php"
method="POST"
enctype="multipart/form-data">

<input
type="hidden"
name="artist_id"
value="<?php echo $artist_id;?>">

<input
type="file"
name="artwork"
class="form-control mb-3"
required>

<button
class="btn btn-primary">

Upload Artwork

</button>

</form>

</div>

<?php } ?>


<div class="row g-3">

<?php foreach($artworks as $i=>$img){ ?>

<div class="col-md-4">

<div class="card shadow border-0">

<img
src="<?php echo $img;?>"
class="img-fluid artwork-thumb"
style="
width:100%;
height:auto;
display:block;
cursor:pointer;
"
data-index="<?php echo $i;?>"
data-bs-toggle="modal"
data-bs-target="#artModal">

<div class="card-body text-center py-2">

<?php

$canDelete=false;

if(isset($_SESSION['role'])){

if($_SESSION['role']=="admin"){

$canDelete=true;

}

elseif(
$_SESSION['role']=="artist"
&&
isset($_SESSION['user_id'])
&&
$_SESSION['user_id']==$artist_id
){

$canDelete=true;

}

}

if($canDelete){

?>

<a
href="delete_artwork.php?id=<?php echo $i; ?>&image=<?php echo urlencode($img); ?>&artist_id=<?php echo $artist_id;?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this artwork?')">

Delete Artwork

</a>

<?php } ?>

</div>

</div>

</div>

<?php } ?>

</div>

<hr>

<h4>

Commission This Artist

</h4>

<form
action="checkout.php"
method="POST"
class="text-start">

<input
type="hidden"
name="artist_id"
value="<?php echo $artist['id'];?>">

<input
type="hidden"
name="artist_name"
value="<?php echo htmlspecialchars($artist['name']);?>">

<div class="mb-3">

<label>

Commission Type

</label>

<select
id="commissionSelect"
name="commission_type"
class="form-select"
required>

<option value="">Select type</option>

<option value="Emoji" data-price="25">
$25 — Emoji/Icon
</option>

<option value="Portrait" data-price="50">
$50 — Portrait
</option>

<option value="Half Body" data-price="75">
$75 — Half Body
</option>

<option value="Full Illustration" data-price="100">
$100 — Full Illustration
</option>

</select>

</div>

<input
type="hidden"
name="price"
id="priceInput">

<div
id="convertedPrice"
class="alert alert-info">

Select a commission type

</div>

<div class="mb-3">

<label>

Description / Notes

</label>

<textarea
name="notes"
id="notesBox"
class="form-control"
rows="4"
required></textarea>

<button
type="button"
id="generateAI"
class="btn btn-secondary mt-2">

 Generate AI Prompt

</button>

</div>

<button
class="btn btn-danger btn-lg w-100">

Proceed to Payment

</button>

</form>

</div>

</div>

</div>

</div>

<?php include "partials/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

const select=
document.getElementById(
"commissionSelect"
);

const priceInput=
document.getElementById(
"priceInput"
);

const convertedPrice=
document.getElementById(
"convertedPrice"
);

select.addEventListener(

"change",

function(){

let usd=

this.options[
this.selectedIndex
]

.getAttribute(
"data-price"
);

priceInput.value=
usd;

fetch(

"get_conversion.php?usd="
+
usd

)

.then(
response=>response.json()
)

.then(data=>{

if(data.success){

convertedPrice.innerHTML=

"USD: $"
+
usd

+
"<br>PHP: ₱"
+
data.php;

}

});

}

);


/* AI */

document
.getElementById(
"generateAI"
)

.addEventListener(

"click",

function(){

let notesBox=
document.getElementById(
"notesBox"
);

let prompt=
notesBox.value;

if(prompt.trim()==""){

alert(
"Enter a short idea first"
);

return;

}

this.innerText=
"Generating...";

fetch(
"generate_prompt.php",
{
method:"POST",
headers:{
"Content-Type":
"application/x-www-form-urlencoded"
},
body:
"prompt="+
encodeURIComponent(prompt)
}
)

.then(
response=>response.json()
)

.then(data=>{

if(data.success){

notesBox.value=
data.generated_prompt;

}else{

alert(
data.message
);

}

})

.finally(()=>{

document.getElementById(
"generateAI"
)
.innerText=
" Generate AI Prompt";

});

});

</script>

</body>
</html>