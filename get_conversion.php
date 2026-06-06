<?php

include "config/exchange.php";

header(
'Content-Type: application/json'
);

$usd=
$_GET['usd'];

$url=

"https://v6.exchangerate-api.com/v6/"
.
EXCHANGE_API_KEY
.
"/latest/USD";

$data=
json_decode(
file_get_contents($url),
true
);

if(
$data["result"]
=="success"
){

$rate=

$data["conversion_rates"]["PHP"];

$php=

$usd*$rate;

echo json_encode([

"success"=>true,

"php"=>number_format(
$php,
2
)

]);

}
else{

echo json_encode([

"success"=>false

]);

}

?>