<?php

session_start();
if (isset($_SESSION['admin_id']) && $_SESSION['admin_id'] != null) {
    $admin_username = $_SESSION['admin_username'];
    
?>
<?php
if (isset($_GET['edit_msg']) && $_GET['edit_msg'] == 1) {
    echo "<script>
    alert('Users edited!');
    window.location.assign('view_users.php');
    </script>";
}
?>

<!doctype html>
<html lang="en">

 
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>View Users -Online Cake Shop</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link href="../fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../fonts/fontawesome/css/fontawesome-all.css">
    <link rel="stylesheet" href="../css/dataTables.bootstrap4.css">
</head>

<body>
    <?php include("include/header.php");?>
    <div class="dashboard-wrapper">
            <div class="container-fluid dashboard-content">
                <!-- ============================================================== -->
                <!-- pageheader -->
                <!-- ============================================================== -->
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="page-header">
                            <h2 class="pageheader-title">Users</h2>
                            <!--<p class="pageheader-text"></p>-->
                            <div class="page-breadcrumb">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="dashboard.php" class="breadcrumb-link">Dashboard</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">View Users</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="card">
                            <h5 class="card-header">Users Table</h5>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered first">
                                        <thead>
                                            <tr>
                                                <th>S. No.</th>
                                                <th>User_id</th>
                                                <th>Username</th>
                                                <th>Email</th>
                                                <th>Mobile</th>
                                                <th>Address</th>
                                                <th>Password</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            require_once('../config.php');
                                            $select = "SELECT * FROM user_registration";
                                            $query = mysqli_query($conn, $select);
                                            $i = 1;
                                            while ($res = mysqli_fetch_assoc($query)) {
                                            ?>
                                            <tr>
                                                <td><?php echo $i++;?></td>
                                                <td><?php echo $res['user_id'];?></td>
                                                <td><?php echo $res['username'];?></td>
                                                <td><?php echo $res['email'];?></td>
                                                <td><?php echo $res['contact'];?></td>
                                                <td><?php echo $res['address'];?></td>
                                                <td><?php echo $res['password'];?></td>
                                                <td>
                                                    <button data-toggle="modal" data-target="#exampleModal" class="btn btn-space btn-primary" onclick="edit_users(<?php echo $res['user_id'];?>)">Edit</button>
                                                    <button onclick="delete_users(<?php echo $res['user_id'];?>)" class="btn btn-space btn-secondary">DELETE</button>
                                                </td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>S. No.</th>
                                                <th>User_id</th>
                                                <th>Username</th>
                                                <th>Email</th>
                                                <th>Mobile</th>
                                                <th>Address</th>
                                                <th>Password</th>
                                                <th>Action</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- footer -->
            <?php include("include/footer.php")?>
            <!-- end footer -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- end main wrapper -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- end main wrapper -->
    <!-- ============================================================== -->
    <div class="modal fade" id="exampleModal" data-backdrop="static" tabindex="-1" role="dialog">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Edit users</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form action="edit_users.php" id="form" method="post" enctype="multipart/form-data">
            <div class="modal-body">
                <div class="card">
                    <h5 class="card-header">Edit users</h5>
                    <div class="card-body">    
                        <div class="form-group">
                            <label for="inputUserName">Username</label>
                            <input id="inputUserName" type="text" name="username" required="" placeholder="Enter username" autocomplete="off" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="inputUserEmail">Email</label>
                            <input id="inputUserEmail" type="email" name="email" required="" placeholder="Enter email" autocomplete="off" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="inputUserPassword">Password</label>
                            <input id="inputUserPassword" type="password" name="password" required="" placeholder="Enter password" autocomplete="off" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="inputUserMobile">Mobile No.</label>
                            <input id="inputUserMobile" type="tel" name="contact" required="" placeholder="Enter mobile no." pattern="[0-9]{10}" autocomplete="off" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="inputUserAddress">Address</label>
                            <input id="inputUserAddress" type="text" name="address" required="" placeholder="Enter address" autocomplete="off" class="form-control">
                        </div>
                        <input type="hidden" name="hidden_users">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="reset" class="btn btn-space btn-secondary">Clear</button>
                <button type="submit" class="btn btn-space btn-primary">Save changes</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <!-- Optional JavaScript -->
    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/bootstrap.bundle.js"></script>
    <script src="../js/jquery.slimscroll.js"></script>
    <script src="../js/main-js.js"></script>
    <script src="../js/jquery.dataTables.min.js"></script>
    <script src="../js/dataTables.bootstrap4.min.js"></script>
    <script src="../js/data-table.js"></script>
    <script>
        function edit_users(user_id) {
            $.ajax({
                url:'get_users.php',
                data:'id='+user_id,
                method:'get',
                dataType:'json',
                success:function(res){
                    console.log(res);
                    $('input[name="username"]').val(res.username);
                    $('input[name="email"]').val(res.email);
                    $('input[name="password"]').val(res.password);
                    $('input[name="contact"]').val(res.contact);
                    $('input[name="address"]').val(res.address);
                    $('input[name="hidden_users"]').val(res.user_id);
                }
            })
        }
        function delete_users(user_id) {
            var flag = confirm("Do you want to delete?");
            if (flag) {
                window.location.href = "delete_users.php?user_id="+user_id;
            }
        }
    </script>
</body>
 
</html>
<?php
}
else {
    header("Location: index.php");
}
?>