<?php
require_once('../config.php');
$id = $_GET['id'];
$select = "SELECT * FROM user_registration where user_id = $id";
$query = mysqli_query($conn, $select);
$res = mysqli_fetch_assoc($query);
echo json_encode($res);
?>