<?php
// local variable

// function getName(){
//     $name = "chetan";
//     echo $name;
// }
// getName();


// all varibale are access in function is called globle variable

// $name = "dev";
// function getName(){
//     global $name;
//     echo $name;
// }
// getName();

// nested function 

$raj = "rajkapoor";
function test(){
    $name = "raju";
    echo $name;

     function tested(){
        global $raj;
        echo $raj;
     }
}


test();
echo "<br>";
tested();


?>