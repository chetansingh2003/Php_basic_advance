<?php
$userDetails=[
    ["No"=>1,"Name"=>"chetan","City"=>"up"],
    ["No"=>2,"Name"=>"dev","City"=>"delhi"],
    ["No"=>3,"Name"=>"robin","City"=>"bihar"]
];
 echo "<table border=1>";
foreach($userDetails as $data){
    echo "<tr>";
    foreach($data as $item){
        echo "<td>";
        echo $item;
        echo "</td>";
    }
    echo "</tr>";
}
echo "</table>"

?>