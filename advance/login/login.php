<?php
// Accessing data from GET method
if ($_GET) {
    $name = $_GET['user_name'];
$password = $_GET['user_password'];

// Displaying the received data
echo "User Name: " . $name . "<br>";
echo "Password: " . $password;
}

?>
