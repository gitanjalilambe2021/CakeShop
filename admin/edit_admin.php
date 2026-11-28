<?php
require_once('../config.php');
$username = $_POST['admin_username'];
$email = $_POST['admin_email'];
$password = $_POST['admin_password'];
$hidden_id = $_POST['hidden_users'];
$update = "UPDATE admin_registration SET admin_username = '$username',admin_email = '$email', admin_password = '$password' where hidden_users = $hidden_id";
mysqli_query($conn, $update);
header('Location: view_admin.php?edit_msg=1');
?>
