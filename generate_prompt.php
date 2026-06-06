<?php
session_start();

require 'vendor/autoload.php';
include "config/openai.php";

header('Content-Type: application/json');

if(!isset($_POST['prompt'])){

echo json_encode([

"success"=>false,
"message"=>"No prompt provided"

]);

exit();

}

$userPrompt=trim($_POST['prompt']);

try{

$client=\OpenAI::client(

OPENAI_API_KEY

);

$response=$client->chat()->create([

'model'=>'gpt-3.5-turbo',

'messages'=>[

[
'role'=>'system',

'content'=>

'You are an AI assistant for an artist commission website.
Expand short commission ideas into detailed artistic prompts that artists can use.
Make the prompt visually rich and descriptive.'

],

[
'role'=>'user',

'content'=>$userPrompt
]

]

]);

$result=

$response
->choices[0]
->message
->content;

echo json_encode([

"success"=>true,

"generated_prompt"=>$result

]);

}
catch(Exception $e){

echo json_encode([

"success"=>false,

"message"=>$e->getMessage()

]);

}

?>