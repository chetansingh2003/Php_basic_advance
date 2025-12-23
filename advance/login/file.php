<?php 
// print_r($_FILES['fileupload']);

if($_FILES['fileupload']){

$path = $_FILES['fileupload']['name'];
// echo $path;
$upload_path ="./uploads/".$path;
// $upload_path='./uploade/'.$path;
// echo $upload_path;
 
if(move_uploaded_file($_FILES['fileupload']['tmp_name'], $upload_path)){
    echo "file uploade";
}else{
    die("failed to file found");
}
}
else{
    die("no file to upload");

}


?>