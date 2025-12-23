<?php
$user = ["anil","sidhu","raju","raam","kanpur"];
// $users="array";

// 1. how to check array 

// if(is_array($users)){
//     echo "this is array";
// } else {
//     echo "this is not an array";
// }

// 2. count array
// echo count($user);

// 3. remove element in array
// unset ($user[2]);
// print_r($user);


//  4. array add element

// array_push($user,"mard");
// print_r($user);

// 5 . array remove element

// array_pop($user);
// print_r($user);

//  6 . array print only keys

$users= ["name"=>"chetan","age"=>23,"sex"=>"male","contery"=>"india"];
// print_r(array_keys($users));

// echo implode($users)


// $str="hello,  how , are, you,   chetan";
// print_r(explode(",",$str));

$data=array_merge($user,$users);
print_r($data);

?>