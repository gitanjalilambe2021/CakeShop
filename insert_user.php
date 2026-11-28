<?php
require_once('config.php');
$users_username = $_POST['username'];
$users_email = $_POST['email'];
$users_mobile = $_POST['contact'];
$users_address = $_POST['address'];
$users_password = $_POST['password'];
$insert = "INSERT INTO user_registration (username, email, contact, address, password) values ('$users_username', '$users_email', '$users_mobile', '$users_address', '$users_password')";
$select = "SELECT * FROM user_registration where username = '$users_username'";
$query = mysqli_query($conn, $select);
$res = mysqli_fetch_assoc($query);
if (mysqli_num_rows($query) > 0) {
	header("Location: user_register.php?register_msg=1");
}
else {
	mysqli_query($conn, $insert);
	header("Location: login_user.php");
}
?>