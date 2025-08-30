<?php
$servername = "localhost";
$username = "pharisa";
$password = "071121Aa@";
$db = "pharisa";

$conn = mysqli_connect($servername, $username, $password, $db);

if (!$conn) {
    die("Connection failed: " .mysqli_connect_error());
}
//echo "Connected successfully";
?>