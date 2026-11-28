<?php
require_once('../config.php');
$id = $_GET['admin_id'];
$select = "SELECT * FROM admin_registration where admin_id=$id";
$query = mysqli_query($conn, $select);
$res = mysqli_fetch_assoc($query);
echo json_encode($res);
?>