<?php 
setcookie("fruit","apple",time()+(86400));

if(isset($_COOKIE['fruit'])){
    echo "current cookies is" .$_COOKIE['fruit'];
}else{
    echo "cookies are not available";
}


?>