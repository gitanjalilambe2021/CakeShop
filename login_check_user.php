<?php
require_once('config.php');
$user_username = $_POST['username'];
$user_password = $_POST['password'];
$select = "SELECT * FROM user_registration where username = '$user_username' AND password = '$user_password'";
$query = mysqli_query($conn, $select);
$res = mysqli_fetch_assoc($query);
if (mysqli_num_rows($query) > 0) {
	session_start();
	$_SESSION['user_id'] = $res['user_id'];
	$_SESSION['username'] = $res['username'];
	header("Location: index.php?login_success=1");
} 
else {
	header("Location: login_user.php?login_error=1");
}
?>
