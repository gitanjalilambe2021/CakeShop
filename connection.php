<?php
function connectdb(){

$servername = "localhost";
$username = "root";
$password = "";
$database = "onlinecakeshop";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
    echo "connected";
}

return $conn;

}
?>




