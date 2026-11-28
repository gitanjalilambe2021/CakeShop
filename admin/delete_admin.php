<?php
$admin_id = $_GET['admin_id'];
require_once('../config.php');
$delete = "DELETE FROM admin_registration where admin_id = $admin_id";
mysqli_query($conn, $delete);
header("Location: view_admin.php");
?>