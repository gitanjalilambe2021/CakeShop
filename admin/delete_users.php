<?php
$user_id = $_GET['user_id'];
require_once('../config.php');
$delete = "DELETE FROM user_registration where user_id = $user_id";
mysqli_query($conn, $delete);
header("Location: view_users.php");
?>