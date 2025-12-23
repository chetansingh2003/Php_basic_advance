<?php
$userDetails=[
    [1,"chetan","up"],
    [2,"dev","delhi"],
    [3,"robin","bihar"]
];
// echo "<pre>";
// print_r($userDetails);
// echo "<pre>";

for ($i=0; $i < count($userDetails); $i++) { 
    // echo $userDetails[$i];
    for ($j=0; $j < count($userDetails[$i]); $j++) { 
        echo $userDetails[$i] [$j];
        echo "<br>";
    }

}

?>