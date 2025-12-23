<?php
// $to=7;
// for ($i=0; $i < 10; $i++) { 
//     echo $i;
//     if ($i==$to) {
//         break;
//     }
//     echo "<br>";
// }


for ($i=0; $i < 10; $i++) { 
    if ($i==3 || $i==6) {
        continue;
    }
    echo $i;
    echo "<br>";
}

?>