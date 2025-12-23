<?php
if(isset($_POST["fileName"])){

$fileName="file/".$_POST["fileName"];
$content=$_POST["content"];
$file=fopen($fileName,"w") or die("unable to create file");
fwrite($file,$content);
fclose($file);
echo "file Created";

}


?>


<form action="" method="post">
    <input type="text" placeholder="Enter the file name" name="fileName">
    <br>
    <br>
    <textarea name="content" id="">
    </textarea>
    <br>
    <br>
    <button value="">Create file</button>
</form>