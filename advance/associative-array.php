<?php
$userDetails = [
    "name"=>"Chetan",
    "age"=>29,
    "course"=>"BCA",
    "city"=>"Ghaziabad",
    "state"=>"Up"
];

// foreach($userDetails as $key => $data){
//     echo $key ." is ".$data;
//     echo "<br>";
// }

foreach($userDetails as $key => $data):
    echo $key . " is a " . $data;
    echo "<br>";
endforeach;

?>