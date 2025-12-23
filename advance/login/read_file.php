<?php
if(isset($_FILES['file'])){
$file=$_FILES['file']['tmp_name'];
$MyFile = fopen($file,"r") or die("unable to file read");
echo fread($MyFile,filesize($file));
fclose($MyFile);



}


?>


<form action="" method="post" enctype="multipart/form-data">
    <input type="file" name="file">
    <br>
    <br>
    <button>Read file</button>
</form>