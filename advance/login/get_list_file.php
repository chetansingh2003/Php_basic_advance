<?php

$path="file";
$items=scandir($path);
$items = array_diff($items,array(".",".."));
foreach($items as $item){

    echo "<a href=./file/$item > $item </a>";
    echo "<br>";
}


?>