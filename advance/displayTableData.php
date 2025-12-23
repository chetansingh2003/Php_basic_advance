
    <!-- <table border="1">
        <tr>
            <td>S.N</td>
            <td>Name</td>
            <td>Email</td>
        </tr>
        <tr>
            <td>1</td>
            <td>Chetan</td>
            <td>chetan@test.com</td>
        </tr>
         <tr>
            <td>1</td>
            <td>Chetan</td>
            <td>chetan@test.com</td>
        </tr>
         <tr>
            <td>1</td>
            <td>Chetan</td>
            <td>chetan@test.com</td>
        </tr>
         <tr>
            <td>1</td>
            <td>Chetan</td>
            <td>chetan@test.com</td>
        </tr>
    </table> -->



<?php
$userDetails=[
    [1,"chetan","up"],
    [2,"dev","delhi"],
    [3,"robin","bihar"]
];
echo "<table border=1>";
for ($i=0; $i < count($userDetails); $i++) { 
    echo "<tr>";
    for ($j=0; $j < count($userDetails); $j++) { 
        echo "<td>";
        echo $userDetails[$i][$j];
        echo "</td>";
    }
    echo "</tr>";
  
}
echo "</table>";
?>
