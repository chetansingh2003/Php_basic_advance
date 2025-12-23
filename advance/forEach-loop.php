<?php
$users=["Anil","Chetan","Dev","Sidd","Monika"];
// foreach ($users as $x) {
//     echo "<h1>".$x."</h1>";
//     echo "<br>";
// }

// foreach ($users as $x){
//     echo $x;
//     echo "<br>";
//     if($x=="Dev"){
//         break;
//     }
// }

// foreach ($users as $x){
   
//     if($x=="Dev"){
//         continue;
//     }
//     echo $x;
//     echo "<br>";
// }

foreach ($users as $x):
    echo $x;
    echo "<br>";
endforeach;

?>