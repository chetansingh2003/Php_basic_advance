<?php

// convert array to json 
// $user=["name"=>"chetan","age"=>30,"email"=>"chetantest@gmail.com"];
// // print_r($user);
// $userJson = json_encode($user);
// echo $userJson;

// convert json to arrya
$data='{"name":"chetan","age":30,"email":"chetantest@gmail.com"}';
$dataArray = json_decode($data,true);
print_r($dataArray);


?>