<?php
session_start();
error_reporting(0);
ini_set('date.timezone', 'Asia/Jakarta');
include "../assets/database.php";

if(isset($_POST['username'])){
    $db       = new database();
    $username = $db->escape($_POST['username']);
    $password = md5($_POST['password']);

    $cekKode = $db->get_data("SELECT COUNT(username) AS jml FROM admin
                WHERE username='".$username."' AND password='".$password."'");

    if($cekKode['jml'] < 1){
        echo "<script> alert('User tidak terdaftar');
            document.location='login.php'; </script>";
    } else {
        $data = $db->get_data("SELECT * FROM admin
                WHERE username='".$username."' AND password='".$password."'");
        $_SESSION['username'] = $data['username'];
        $_SESSION['password'] = $data['password'];
        echo "<script> document.location='index.php'; </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Login Back-end Web Aplication</title>
    <style>
        .login-panel { margin-top: 10%; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-4">
                <div class="login-panel card">
                    <div class="card-header">
                        <h5 class="mb-0">Sign In</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Username:</label>
                                <input class="form-control" placeholder="username"
                                    name="username" type="text" autofocus required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password:</label>
                                <input class="form-control" placeholder="Password"
                                    name="password" type="password" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Login</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>