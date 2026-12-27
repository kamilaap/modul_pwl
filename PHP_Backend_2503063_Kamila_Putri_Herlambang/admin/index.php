<?php
session_start();
error_reporting(0);
ini_set('date.timezone', 'Asia/Jakarta');
include "../assets/database.php";
include "../assets/tgl_indo.php";

if(empty($_SESSION['username']) AND empty($_SESSION['password'])){
    header("Location: login.php");
    exit();
} else {
    $db = new database();
    $data_admin = $db->get_data("SELECT * FROM admin WHERE username='".$_SESSION['username']."'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
    <title>Back-end Web Aplication</title>
</head>
<body>
    <div class="container">
        <h2>Back-end Web Aplication</h2>
        <div class="row">
            <div class="col-sm-3">
                <div class="list-group">
                    <a class="list-group-item list-group-item-action" href="index.php?page=admin">Admin</a>
                    <a class="list-group-item list-group-item-action" href="index.php?page=kategori">Kategori</a>
                    <a class="list-group-item list-group-item-action" href="index.php?page=artikel">Artikel</a>
                    <a class="list-group-item list-group-item-action text-danger" href="logout.php">Logout</a>
                </div>
            </div>
            <div class="col-sm-9">
                <?php
                $page = isset($_GET['page']) ? $_GET['page'] : 'admin';
                switch($page){
                    default:
                        include "page/admin.php";
                    break;
                    case 'kategori':
                        include "page/kategori.php";
                    break;
                    case 'artikel':
                        include "page/artikel.php";
                    break;
                }
                ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        if(document.getElementById('editor')){
            CKEDITOR.replace('editor');
        }
    </script>
</body>
</html>
<?php } ?>