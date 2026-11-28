<?php
require_once('../config.php');
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$contact = $_POST['contact'];
$address = $_POST['address'];
$role = $_POST['role'];
$hidden_id = $_POST['hidden_users'];
$update = "UPDATE user_registration SET username = '$username',email = '$email', password = '$password', contact = '$contact', address = '$address',role = '$role' where user_id = $hidden_id";
mysqli_query($conn, $update);
header('Location: view_users.php?edit_msg=1');
?>